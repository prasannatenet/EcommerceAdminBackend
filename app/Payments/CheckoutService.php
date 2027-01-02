<?php

namespace App\Payments;

use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Support\GehnaCoinConversion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private OrderService $orders) {}

    /** @param array<string, string> $address
     * @param  array<string, mixed>  $options
     */
    public function createOrder(User $user, PaymentProvider $provider, array $address, string $token, array $options = []): Order
    {
        return DB::transaction(function () use ($user, $provider, $address, $token, $options): Order {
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
            $subtotalPaise = 0;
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
                $subtotalPaise += $linePaise;
                $items[] = ['product_id' => $product->id, 'product_name' => $product->name, 'sku' => $product->sku, 'quantity' => $cartItem->quantity, 'unit_price' => $unitPaise / 100, 'line_total' => $linePaise / 100];
            }

            $remainingQuantities = $cart->pluck('quantity', 'product_id')->map(fn ($quantity): int => (int) $quantity)->all();
            $comboDiscountPaise = 0;
            $combos = DB::table('combos')->where('is_active', true)
                ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))->get();
            foreach ($combos as $combo) {
                $productIds = DB::table('combo_product')->where('combo_id', $combo->id)->pluck('product_id')->all();
                if (count($productIds) < 2 || collect($productIds)->contains(fn ($id): bool => ! isset($remainingQuantities[$id]))) {
                    continue;
                }
                $sets = min(array_map(fn ($id): int => $remainingQuantities[$id], $productIds));
                if ($sets < 1) {
                    continue;
                }
                $setTotalPaise = array_sum(array_map(fn ($id): int => (int) round((float) $products[$id]->sale_price * 100), $productIds));
                $discountPerSet = $combo->discount_type === 'percent'
                    ? (int) round($setTotalPaise * (float) $combo->discount_value / 100)
                    : (int) round((float) $combo->discount_value * 100);
                $comboDiscountPaise += min($setTotalPaise, max(0, $discountPerSet)) * $sets;
                foreach ($productIds as $id) {
                    $remainingQuantities[$id] -= $sets;
                }
            }
            $comboDiscountPaise = min($comboDiscountPaise, $subtotalPaise);

            $couponCode = trim((string) ($options['coupon_code'] ?? ''));
            $couponDiscountPaise = 0;
            $couponRewardCoins = 0;
            if ($couponCode !== '') {
                $coupon = DB::table('coupons')->where('code', $couponCode)->lockForUpdate()->first();
                if (! $coupon || ! $coupon->is_active || ($coupon->starts_at && $coupon->starts_at > now())
                    || ($coupon->expires_at && $coupon->expires_at < now())
                    || ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses)
                    || ($coupon->min_order_amount !== null && $subtotalPaise < (int) round((float) $coupon->min_order_amount * 100))) {
                    throw ValidationException::withMessages(['coupon_code' => 'This coupon is unavailable for this order.']);
                }
                $eligiblePaise = $subtotalPaise - $comboDiscountPaise;
                $couponDiscountPaise = match ($coupon->type) {
                    'percent' => (int) round($eligiblePaise * (float) $coupon->amount / 100),
                    'fixed' => (int) round((float) $coupon->amount * 100),
                    'buy_get' => $this->buyGetDiscount($items, (int) $coupon->buy_quantity, (int) $coupon->get_quantity),
                    'gehna_coins' => 0,
                    default => throw ValidationException::withMessages(['coupon_code' => 'This coupon type cannot be used at checkout.']),
                };
                $couponRewardCoins = $coupon->type === 'gehna_coins' ? (int) $coupon->reward_coins : 0;
                $couponDiscountPaise = min($eligiblePaise, max(0, $couponDiscountPaise));
                DB::table('coupons')->where('id', $coupon->id)->increment('used_count');
            }

            $shippingSettings = Setting::query()
                ->where('scope', 'shop')
                ->whereIn('key', ['shipping_charge', 'free_shipping_threshold'])
                ->pluck('value', 'key');
            $configuredShippingChargePaise = max(0, (int) round((float) ($shippingSettings['shipping_charge'] ?? 0) * 100));
            $freeShippingThresholdPaise = max(0, (int) round((float) ($shippingSettings['free_shipping_threshold'] ?? 0) * 100));
            $shippingChargePaise = $freeShippingThresholdPaise > 0 && $subtotalPaise >= $freeShippingThresholdPaise
                ? 0
                : $configuredShippingChargePaise;
            $coins = (int) ($options['coins_to_redeem'] ?? 0);
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $payableBeforeCoins = $subtotalPaise - $comboDiscountPaise - $couponDiscountPaise + $shippingChargePaise;
            $coinValuePaise = GehnaCoinConversion::paisePerCoin();
            $coinsDiscountPaise = $coins * $coinValuePaise;
            if ($coins < 0 || $coins > $user->gehna_coins || $coinsDiscountPaise > $payableBeforeCoins) {
                throw ValidationException::withMessages(['coins_to_redeem' => 'The selected Gehna Coins exceed your balance or order total.']);
            }
            $totalPaise = $payableBeforeCoins - $coinsDiscountPaise;
            if ($totalPaise < 1) {
                throw ValidationException::withMessages(['cart' => 'The order total must be at least ₹0.01.']);
            }

            $order = Order::query()->create([
                'user_id' => $user->id,
                'payment_provider_id' => $provider->id,
                'checkout_token' => $token,
                'status' => 'pending',
                'payment_status' => $provider->slug === 'cod' ? 'pending' : 'initiated',
                'subtotal' => $subtotalPaise / 100,
                'combo_discount' => $comboDiscountPaise / 100,
                'coupon_discount' => $couponDiscountPaise / 100,
                'coins_discount' => $coinsDiscountPaise / 100,
                'shipping_charge' => $shippingChargePaise / 100,
                'coupon_code' => $couponCode ?: null,
                'coins_redeemed' => $coins,
                'coupon_reward_coins' => $couponRewardCoins,
                'total' => $totalPaise / 100,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $address['phone'],
                'shipping_address' => $address,
                'billing_address' => $options['billing_address'] ?? $address,
            ]);
            $order->items()->createMany($items);
            $order->transactions()->create(['payment_provider_id' => $provider->id, 'status' => $provider->slug === 'cod' ? 'pending' : 'initiated', 'amount' => $order->total, 'currency' => 'INR']);
            if ($coins > 0) {
                $user->decrement('gehna_coins', $coins);
                DB::table('order_coin_redemptions')->insert(['order_id' => $order->id, 'user_id' => $user->id, 'coins' => $coins, 'created_at' => now(), 'updated_at' => now()]);
            }

            return $order;
        });
    }

    /** @param array<int, array<string, mixed>> $items */
    private function buyGetDiscount(array $items, int $buyQuantity, int $getQuantity): int
    {
        if ($buyQuantity < 1 || $getQuantity < 1) {
            return 0;
        }
        $unitPrices = [];
        foreach ($items as $item) {
            array_push($unitPrices, ...array_fill(0, $item['quantity'], (int) round($item['unit_price'] * 100)));
        }
        sort($unitPrices);
        $freeUnits = intdiv(count($unitPrices), $buyQuantity + $getQuantity) * $getQuantity;

        return array_sum(array_slice($unitPrices, 0, $freeUnits));
    }

    public function complete(Order $order, ?string $gatewayPaymentId = null): Order
    {
        return $this->orders->markPaid($order, $gatewayPaymentId);
    }

    public function confirmCod(Order $order): Order
    {
        return $this->orders->confirmCod($order);
    }
}
