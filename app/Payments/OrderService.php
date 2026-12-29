<?php

namespace App\Payments;

use App\Jobs\SendOrderWhatsAppConfirmation;
use App\Mail\OrderInvoice;
use App\Models\CartSession;
use App\Models\CustomerEvent;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class OrderService
{
    public function confirmCod(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $locked = Order::query()->with('paymentProvider')->lockForUpdate()->findOrFail($order->id);
            if ($locked->paymentProvider->slug !== 'cod' || $locked->status === 'cancelled') {
                throw ValidationException::withMessages(['order' => 'This order cannot be confirmed as cash on delivery.']);
            }
            if ($locked->invoice_queued_at) {
                return $locked;
            }

            $this->clearPurchasedCart($locked);
            $locked->invoice_queued_at = now();
            $locked->save();
            $this->queueInvoice($locked);
            CustomerEvent::query()->create(['user_id' => $locked->user_id, 'event_type' => 'order_placed', 'total' => $locked->total, 'order_reference' => (string) $locked->id, 'occurred_at' => now()]);

            return $locked;
        });
    }

    public function markPaid(Order $order, ?string $gatewayPaymentId = null): Order
    {
        return DB::transaction(function () use ($order, $gatewayPaymentId): Order {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($locked->status === 'cancelled') {
                throw ValidationException::withMessages(['order' => 'A cancelled order cannot be marked paid.']);
            }

            if ($locked->payment_status === 'paid' && $locked->stock_deducted_at) {
                return $locked;
            }

            $stockAvailable = $this->deductStock($locked, false);
            $locked->payment_status = 'paid';
            $locked->paid_at ??= now();
            $locked->status = $stockAvailable ? ($locked->status === 'pending' || $locked->status === 'requires_attention' ? 'processing' : $locked->status) : 'requires_attention';
            if (filled($gatewayPaymentId)) {
                $locked->gateway_payment_id = $gatewayPaymentId;
            }
            $locked->save();
            $locked->transactions()->where('type', 'payment')->latest('id')->first()?->update(['status' => 'captured', 'gateway_payment_id' => $locked->gateway_payment_id]);
            $this->clearPurchasedCart($locked);
            if (! $locked->invoice_queued_at) {
                $locked->invoice_queued_at = now();
                $locked->save();
                $this->queueInvoice($locked);
            }
            CustomerEvent::query()->create(['user_id' => $locked->user_id, 'event_type' => 'payment_captured', 'total' => $locked->total, 'order_reference' => (string) $locked->id, 'occurred_at' => now()]);

            return $locked;
        });
    }

    public function changeStatus(Order $order, string $status, ?string $reason = null, bool $customerInitiated = false): Order
    {
        $cancelledNow = false;
        $updated = DB::transaction(function () use ($order, $status, $reason, $customerInitiated, &$cancelledNow): Order {
            $locked = Order::query()->with('paymentProvider')->lockForUpdate()->findOrFail($order->id);
            if ($status === 'cancelled' && $customerInitiated && ! in_array($locked->status, ['pending', 'processing'], true)) {
                throw ValidationException::withMessages(['order' => 'Only pending or processing orders can be cancelled.']);
            }
            if ($locked->status === $status) {
                return $locked;
            }
            if ($status === 'cancelled') {
                $cancelledNow = true;

                return $this->cancelLocked($locked, $reason);
            }
            if ($locked->status === 'cancelled' || $locked->status === 'delivered' || $locked->refund_status === 'refunded') {
                throw ValidationException::withMessages(['status' => 'This order cannot move to the selected status.']);
            }
            $progress = ['requires_attention' => 0, 'pending' => 0, 'processing' => 1, 'shipped' => 2, 'delivered' => 3];
            if (($progress[$status] ?? -1) <= ($progress[$locked->status] ?? -1)) {
                throw ValidationException::withMessages(['status' => 'Order status cannot move backward.']);
            }
            if (in_array($status, ['processing', 'shipped', 'delivered'], true)) {
                if ($locked->paymentProvider->slug !== 'cod' && $locked->payment_status !== 'paid') {
                    throw ValidationException::withMessages(['status' => 'Online payment must be paid before fulfillment.']);
                }
                $this->deductStock($locked, true);
            }
            $locked->status = $status;
            if ($status === 'delivered') {
                $locked->delivered_at = now();
                if ($locked->coupon_reward_coins > 0 && ! $locked->coupon_reward_credited_at) {
                    $user = User::query()->lockForUpdate()->findOrFail($locked->user_id);
                    $user->increment('gehna_coins', $locked->coupon_reward_coins);
                    DB::table('order_coin_rewards')->insert(['order_id' => $locked->id, 'user_id' => $user->id, 'coins' => $locked->coupon_reward_coins, 'balance_after' => $user->refresh()->gehna_coins, 'created_at' => now(), 'updated_at' => now()]);
                    $locked->coupon_reward_credited_at = now();
                }
            }
            $locked->save();

            return $locked;
        });

        if ($cancelledNow && app()->bound(CourierGateway::class) && app(CourierGateway::class)->isConfigured()) {
            foreach ($updated->shipments()->whereNotNull('provider_shipment_id')->get() as $shipment) {
                try {
                    app(CourierGateway::class)->cancel($shipment);
                } catch (Throwable $exception) {
                    Log::warning('Courier cancellation needs review.', ['order_id' => $updated->id, 'shipment_id' => $shipment->id, 'error' => $exception->getMessage()]);
                }
            }
        }

        if ($updated->status === config('services.courier.book_on_status') && $status !== 'cancelled') {
            try {
                $this->bookCourierIfConfigured($updated);
            } catch (Throwable $exception) {
                Log::warning('Automatic courier booking needs review.', ['order_id' => $updated->id, 'error' => $exception->getMessage()]);
            }
        }

        return $updated;
    }

    public function bookCourierIfConfigured(Order $order): ?Shipment
    {
        if (! app()->bound(CourierGateway::class) || ! app(CourierGateway::class)->isConfigured()) {
            return null;
        }

        return Cache::lock('courier-book:'.$order->id, 30)->block(5, function () use ($order): ?Shipment {
            if ($order->shipments()->whereNotNull('provider_shipment_id')->exists()) {
                return $order->shipments()->whereNotNull('provider_shipment_id')->first();
            }
            $data = validator(app(CourierGateway::class)->book($order), [
                'partner' => ['required', 'string', 'max:255'],
                'tracking_number' => ['nullable', 'string', 'max:255'],
                'tracking_url' => ['nullable', 'url', 'max:2048'],
                'status' => ['required', 'in:pending,booked,in_transit,delivered'],
                'awb' => ['nullable', 'string', 'max:255'],
                'provider_shipment_id' => ['required', 'string', 'max:255'],
                'label_url' => ['nullable', 'url', 'max:2048'],
            ])->validate();
            $shipment = $order->shipments()->create($data);
            $shipment->events()->create(['status' => $shipment->status, 'description' => 'Shipment booked through courier API', 'occurred_at' => now()]);

            return $shipment;
        });
    }

    public function changePaymentStatus(Order $order, string $status): Order
    {
        if ($status === 'paid') {
            $order->loadMissing('paymentProvider');
            if ($order->paymentProvider->slug !== 'cod') {
                throw ValidationException::withMessages(['payment_status' => 'Online payments can be marked paid only after gateway verification.']);
            }

            return $this->markPaid($order);
        }

        return DB::transaction(function () use ($order, $status): Order {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($locked->payment_status === 'paid' || $locked->status === 'cancelled') {
                throw ValidationException::withMessages(['payment_status' => 'Paid or cancelled orders cannot be marked unpaid.']);
            }
            $locked->payment_status = $status;
            $locked->save();
            $locked->transactions()->where('type', 'payment')->latest('id')->first()?->update(['status' => $status]);

            return $locked;
        });
    }

    private function cancelLocked(Order $order, ?string $reason): Order
    {
        if ($order->status === 'delivered' || $order->refund_status === 'refunded') {
            throw ValidationException::withMessages(['status' => 'Delivered or refunded orders cannot be cancelled.']);
        }
        if ($order->stock_deducted_at && ! $order->inventory_restocked_at) {
            $items = $order->items()->orderBy('product_id')->get();
            $products = Product::query()->whereIn('id', $items->pluck('product_id')->filter())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($items as $item) {
                $product = $products->get($item->product_id);
                if (! $product || ! $product->manage_stock) {
                    continue;
                }
                $before = $product->stock_quantity;
                $product->increment('stock_quantity', $item->quantity);
                InventoryMovement::query()->create(['product_id' => $product->id, 'type' => 'return', 'quantity' => $item->quantity, 'stock_before' => $before, 'stock_after' => $before + $item->quantity, 'reference' => 'Cancelled order #'.$order->id]);
            }
            $order->inventory_restocked_at = now();
        }
        $redemption = DB::table('order_coin_redemptions')->where('order_id', $order->id)->lockForUpdate()->first();
        if ($redemption && ! $redemption->restored_at) {
            $user = User::query()->lockForUpdate()->findOrFail($order->user_id);
            $user->increment('gehna_coins', $redemption->coins);
            DB::table('order_coin_redemptions')->where('id', $redemption->id)->update(['restored_at' => now(), 'updated_at' => now()]);
        }
        if ($order->coupon_code) {
            DB::table('coupons')->where('code', $order->coupon_code)->where('used_count', '>', 0)->decrement('used_count');
        }
        $order->status = 'cancelled';
        $order->cancelled_at = now();
        $order->cancellation_reason = $reason;
        $order->save();
        $order->shipments()->whereNotIn('status', ['delivered', 'cancelled'])->update(['status' => 'cancelled']);

        return $order;
    }

    private function deductStock(Order $order, bool $strict): bool
    {
        if ($order->stock_deducted_at) {
            return true;
        }
        $items = $order->items()->orderBy('product_id')->get();
        $products = Product::query()->whereIn('id', $items->pluck('product_id')->filter())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $shortfall = $items->contains(fn ($item): bool => ($product = $products->get($item->product_id)) === null || ($product->manage_stock && $product->stock_quantity < $item->quantity));
        if ($shortfall) {
            if ($strict) {
                throw ValidationException::withMessages(['status' => 'Stock is insufficient for this order.']);
            }

            return false;
        }
        foreach ($items as $item) {
            $product = $products->get($item->product_id);
            if (! $product->manage_stock) {
                continue;
            }
            $before = $product->stock_quantity;
            $product->decrement('stock_quantity', $item->quantity);
            InventoryMovement::query()->create(['product_id' => $product->id, 'type' => 'sale', 'quantity' => $item->quantity, 'stock_before' => $before, 'stock_after' => $before - $item->quantity, 'reference' => 'Order #'.$order->id]);
        }
        $order->stock_deducted_at = now();

        return true;
    }

    private function clearPurchasedCart(Order $order): void
    {
        foreach ($order->items as $item) {
            $cartItem = DB::table('customer_cart_items')->where('user_id', $order->user_id)->where('product_id', $item->product_id)->where('variation_key', '')->lockForUpdate()->first();
            if (! $cartItem) {
                continue;
            }
            $remaining = $cartItem->quantity - $item->quantity;
            if ($remaining > 0) {
                DB::table('customer_cart_items')->where('id', $cartItem->id)->update(['quantity' => $remaining, 'updated_at' => now()]);
            } else {
                DB::table('customer_cart_items')->where('id', $cartItem->id)->delete();
            }
        }
        CartSession::query()->where('user_id', $order->user_id)->where('status', 'active')->update(['status' => 'converted', 'converted_at' => now(), 'order_reference' => (string) $order->id]);
    }

    private function queueInvoice(Order $order): void
    {
        Mail::to($order->customer_email)->queue((new OrderInvoice($order))->afterCommit());
        SendOrderWhatsAppConfirmation::dispatch($order->id)->afterCommit();
    }
}
