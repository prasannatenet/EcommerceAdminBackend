<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'title_name', 'slug', 'category', 'category_id', 'product_type', 'brand', 'brand_id', 'seller', 'short_description', 'description',
        'product_attribute_id',
        'primary_image', 'additional_images', 'videos', 'variant_option', 'variant_value', 'variants', 'variant_groups', 'tags',
        'regular_price', 'discount_type', 'discount_value', 'sale_price', 'price_change_reason', 'sku',
        'stock_quantity', 'manage_stock', 'weight', 'return_days', 'exchange_days', 'upsell_search',
        'cross_sell_category', 'cross_sell_search', 'discount_title', 'promotional_discount_price',
        'discount_duration', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'seo_slug', 'canonical_url', 'meta_robots',
        'focus_keyword', 'secondary_keywords', 'og_title', 'og_description', 'og_image',
        'twitter_title', 'twitter_description', 'twitter_image', 'image_alt_text',
    ];

    public function publicSlug(): string
    {
        $canonicalPath = parse_url((string) $this->canonical_url, PHP_URL_PATH);

        return is_string($canonicalPath) && preg_match('/^\/[a-z0-9]+(?:-[a-z0-9]+)*$/', $canonicalPath)
            ? ltrim($canonicalPath, '/')
            : ($this->seo_slug ?: $this->slug);
    }

    public function categoryRecord(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function productAttribute(): BelongsTo
    {
        return $this->belongsTo(ProductAttribute::class);
    }

    public function brandRecord(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function catalogTags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'additional_images' => 'array',
            'videos' => 'array',
            'variants' => 'array',
            'variant_groups' => 'array',
            'tags' => 'array',
            'regular_price' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'promotional_discount_price' => 'decimal:2',
            'weight' => 'decimal:2',
            'manage_stock' => 'boolean',
        ];
    }

    /** Scope products by name, SKU, or slug. */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! filled($search)) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($search): void {
            $query->whereLike('name', "%{$search}%")
                ->orWhereLike('sku', "%{$search}%")
                ->orWhereLike('slug', "%{$search}%")
                ->orWhereLike('brand', "%{$search}%")
                ->orWhereLike('variant_option', "%{$search}%")
                ->orWhereLike('variant_value', "%{$search}%")
                ->orWhereLike('tags', "%{$search}%");
        });
    }
}
