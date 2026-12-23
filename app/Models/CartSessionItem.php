<?php

namespace App\Models;

use Database\Factories\CartSessionItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['cart_session_id', 'product_id', 'combo_id', 'variation', 'product_name', 'sku', 'quantity', 'unit_price', 'line_total', 'added_at', 'removed_at'])]
class CartSessionItem extends Model
{
    /** @use HasFactory<CartSessionItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['unit_price' => 'decimal:2', 'line_total' => 'decimal:2', 'added_at' => 'datetime', 'removed_at' => 'datetime'];
    }

    public function cartSession(): BelongsTo
    {
        return $this->belongsTo(CartSession::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(Combo::class);
    }
}
