<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'payment_provider_id', 'checkout_token', 'status', 'payment_status', 'currency', 'subtotal', 'total', 'refunded_total', 'refund_status', 'gateway_order_id', 'gateway_session_id', 'gateway_payment_id', 'customer_name', 'customer_email', 'customer_phone', 'shipping_address', 'paid_at', 'stock_deducted_at', 'inventory_restocked_at'];

    protected function casts(): array
    {
        return ['shipping_address' => 'array', 'subtotal' => 'decimal:2', 'total' => 'decimal:2', 'refunded_total' => 'decimal:2', 'paid_at' => 'datetime', 'stock_deducted_at' => 'datetime', 'inventory_restocked_at' => 'datetime'];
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
}
