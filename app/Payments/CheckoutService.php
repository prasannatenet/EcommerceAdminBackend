<?php

namespace App\Payments;

use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /** @param array<string, string> $address */
    public function createOrder(User $user, PaymentProvider $provider, array $address, string $token): Order
    {
        return DB::transaction(function () use ($user, $provider, $address, $token): Order {
            $existing = Order::query()->where('checkout_token', $token)->lockForUpdate()->first();
            if ($existing) {
                abort_unless($existing->user_id === $user->id && $existing->payment_provider_id === $provider->id, 409);

                return $existing;
            }

            $cart = DB::table('customer_cart_items')->where('user_id', $user->id)->orderBy('product_id')->get();
            if ($cart->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $products = Product::query()->whereIn('id', $cart->pluck('product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $items = [];
            $totalPaise = 0;
            foreach ($cart as $cartItem) {
                $product = $products->get($cartItem->product_id);
                if (! $product || $product->status !== 'published' || $product->product_type !== 'simple' || ($product->manage_stock && $product->stock_quantity < $cartItem->quantity)) {
                    throw ValidationException::withMessages(['cart' => 'A cart item is unavailable or out of stock.']);
                }
                $unitPaise = (int) round((float) $product->sale_price * 100);
                if ($unitPaise <= 0) {
                    throw ValidationException::withMessages(['cart' => 'A cart item has an invalid price.']);
                }
                $linePaise = $unitPaise * $cartItem->quantity;
                $totalPaise += $linePaise;
                $items[] = ['product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku, 'quantity' => $cartItem->quantity, 'unit_price' => $unitPaise / 100, 'line_total' => $linePaise / 100];
            }

            $order = Order::query()->create([
                'user_id' => $user->id,
                'payment_provider_id' => $provider->id,
                'checkout_token' => $token,
                'status' => 'pending',
                'payment_status' => $provider->slug === 'cod' ? 'pending' : 'initiated',
                'subtotal' => $totalPaise / 100,
                'total' => $totalPaise / 100,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $address['phone'],
                'shipping_address' => $address,
            ]);
            $order->items()->createMany($items);
            $order->transactions()->create(['payment_provider_id' => $provider->id, 'status' => $provider->slug === 'cod' ? 'pending' : 'initiated', 'amount' => $order->total, 'currency' => 'INR']);

            return $order;
        });
    }

    public function complete(Order $order, ?string $gatewayPaymentId = null): Order
    {
        return DB::transaction(function () use ($order, $gatewayPaymentId): Order {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $isCod = $locked->paymentProvider->slug === 'cod';
            if ($locked->stock_deducted_at || $locked->payment_status === 'paid') {
                return $locked;
            }

            $items = $locked->items()->orderBy('product_id')->get();
            $products = Product::query()->whereIn('id', $items->pluck('product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $hasShortfall = $items->contains(fn ($item): bool => ($product = $products->get($item->product_id)) === null || ($product->manage_stock && $product->stock_quantity < $item->quantity));

            if (! $hasShortfall) {
                foreach ($items as $item) {
                    $product = $products->get($item->product_id);
                    if ($product->manage_stock) {
                        $before = $product->stock_quantity;
                        $product->decrement('stock_quantity', $item->quantity);
                        InventoryMovement::query()->create(['product_id' => $product->id, 'type' => 'sale', 'quantity' => $item->quantity, 'stock_before' => $before, 'stock_after' => $before - $item->quantity, 'reference' => 'Order #'.$locked->id]);
                    }
                    $cartItem = DB::table('customer_cart_items')->where('user_id', $locked->user_id)->where('product_id', $item->product_id)->where('variation_key', '')->first();
                    if ($cartItem) {
                        $remaining = $cartItem->quantity - $item->quantity;
                        if ($remaining > 0) {
                            DB::table('customer_cart_items')->where('id', $cartItem->id)->update(['quantity' => $remaining, 'updated_at' => now()]);
                        } else {
                            DB::table('customer_cart_items')->where('id', $cartItem->id)->delete();
                        }
                    }
                }
                $locked->stock_deducted_at = now();
                CartSession::query()->where('user_id', $locked->user_id)->where('status', 'active')->update(['status' => 'converted', 'converted_at' => now()]);
            }

            $locked->status = $hasShortfall ? 'requires_attention' : ($isCod ? 'pending' : 'processing');
            $locked->payment_status = $isCod ? 'pending' : 'paid';
            $locked->gateway_payment_id = $gatewayPaymentId;
            $locked->paid_at = $isCod ? null : now();
            $locked->save();
            $locked->transactions()->where('type', 'payment')->latest('id')->first()?->update(['status' => $isCod ? 'pending' : 'captured', 'gateway_payment_id' => $gatewayPaymentId]);
            CustomerEvent::query()->create(['user_id' => $locked->user_id, 'event_type' => $isCod ? 'order_placed' : 'payment_captured', 'total' => $locked->total, 'order_reference' => (string) $locked->id, 'occurred_at' => now()]);

            return $locked;
        });
    }
}
