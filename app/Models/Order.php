<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'payment_provider_id', 'checkout_token', 'status', 'payment_status', 'currency', 'subtotal', 'total', 'refunded_total', 'refund_status', 'gateway_order_id', 'gateway_session_id', 'gateway_payment_id', 'customer_name', 'customer_email', 'customer_phone', 'shipping_address', 'billing_address', 'combo_discount', 'coupon_discount', 'coins_discount', 'shipping_charge', 'coupon_code', 'coins_redeemed', 'coupon_reward_coins', 'coupon_reward_credited_at', 'cancellation_reason', 'cancelled_at', 'delivered_at', 'invoice_queued_at', 'paid_at', 'stock_deducted_at', 'inventory_restocked_at'];

    protected function casts(): array
    {
        return ['shipping_address' => 'array', 'billing_address' => 'array', 'subtotal' => 'decimal:2', 'total' => 'decimal:2', 'combo_discount' => 'decimal:2', 'coupon_discount' => 'decimal:2', 'coins_discount' => 'decimal:2', 'shipping_charge' => 'decimal:2', 'refunded_total' => 'decimal:2', 'coins_redeemed' => 'integer', 'coupon_reward_coins' => 'integer', 'coupon_reward_credited_at' => 'datetime', 'paid_at' => 'datetime', 'stock_deducted_at' => 'datetime', 'inventory_restocked_at' => 'datetime', 'cancelled_at' => 'datetime', 'delivered_at' => 'datetime', 'invoice_queued_at' => 'datetime'];
    }

    #[Scope]
    protected function placed(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->where('payment_status', 'paid')
                ->orWhereHas('paymentProvider', fn (Builder $provider): Builder => $provider->where('slug', 'cod'));
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentProvider(): BelongsTo
    {
        return $this->belongsTo(PaymentProvider::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function returnRequests(): HasMany
    {
        return $this->hasMany(ReturnRequest::class);
    }
}
