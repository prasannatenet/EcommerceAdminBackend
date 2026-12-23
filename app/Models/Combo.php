<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Combo extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'discount_type', 'discount_value', 'starts_at', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return ['discount_value' => 'decimal:2', 'starts_at' => 'datetime', 'expires_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('position')->orderByPivot('position');
    }

    public function sellableProducts(): BelongsToMany
    {
        return $this->products()->where('products.status', 'published');
    }

    public function productsTotal(): float
    {
        return (float) $this->sellableProducts->sum(fn (Product $product): float => (float) $product->sale_price);
    }

    public function discountAmount(): float
    {
        $total = $this->productsTotal();
        $discount = $this->discount_type === 'percent' ? $total * (float) $this->discount_value / 100 : (float) $this->discount_value;

        return min($total, $discount);
    }

    public function finalPrice(): float
    {
        return max(0, $this->productsTotal() - $this->discountAmount());
    }

    public function offerStatus(): string
    {
        if (! $this->is_active) {
            return 'Inactive';
        }
        if ($this->expires_at?->isPast()) {
            return 'Expired';
        }
        if ($this->starts_at?->isFuture()) {
            return 'Scheduled';
        }

        return 'Live';
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! filled($search)) {
            return $query;
        }

        return $query->where(fn (Builder $query) => $query->whereLike('name', "%{$search}%")->orWhereLike('slug', "%{$search}%"));
    }
}
