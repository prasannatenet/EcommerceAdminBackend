<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Slider;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const PRODUCT_CARD_COLUMNS = [
        'id',
        'name',
        'slug',
        'seo_slug',
        'canonical_url',
        'primary_image',
        'additional_images',
        'image_alt_text',
        'regular_price',
        'sale_price',
        'discount_type',
    ];

    public function index(): View
    {
        $sliders = $this->rememberCollection('frontend.home.sliders', function (): Collection {
            return Slider::query()
                ->where('status', 'active')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get([
                    'id',
                    'slider_name',
                    'title',
                    'subtitle',
                    'description',
                    'image_link',
                    'desktop_image',
                    'mobile_image',
                    'button_1',
                    'button_1_link',
                    'button_2',
                    'button_2_link',
                ]);
        });

        $bestSellerProducts = $this->getBestSellerProducts();

        return view('frontend.home', [
            'sliders' => $sliders,
            'bestSellerProducts' => $bestSellerProducts,
        ]);
    }

    public function categoriesIndex(): View
    {
        $categories = $this->rememberCollection('frontend.categories.index', function (): Collection {
            $columns = array_values(array_filter([
                'id',
                'name',
                Schema::hasColumn('categories', 'slug') ? 'slug' : null,
                'image',
            ]));

            return Category::query()
                ->when(Schema::hasColumn('categories', 'position'), fn ($query) => $query->orderBy('position'))
                ->orderBy('name')
                ->get($columns);
        });

        return view('frontend.categories', [
            'categories' => $categories,
        ]);
    }

    public function section(string $section): JsonResponse
    {
        return match ($section) {
            'categories' => $this->categoriesSection(),
            'latest-products' => $this->latestProductsSection(),
            'reels' => $this->reelsSection(),
            default => response()->json(['message' => 'Unknown section.'], 404),
        };
    }

    private function categoriesSection(): JsonResponse
    {
        $categories = $this->rememberCollection('frontend.home.categories', function (): Collection {
            $columns = array_values(array_filter([
                'id',
                'name',
                Schema::hasColumn('categories', 'slug') ? 'slug' : null,
                'image',
            ]));

            return Category::query()
                ->whereHas('products', fn ($query) => $query->where('status', 'published'))
                ->when(Schema::hasColumn('categories', 'position'), fn ($query) => $query->orderBy('position'))
                ->orderBy('name')
                ->limit(4)
                ->get($columns);
        })->take(4);

        return response()->json([
            'html' => view('components.frontend.category-showcase', [
                'categories' => $categories,
            ])->render(),
        ]);
    }

    private function latestProductsSection(): JsonResponse
    {
        $latestProducts = $this->rememberCollection('frontend.home.latest_products', function (): Collection {
            return Product::query()
                ->where('status', 'published')
                ->latest()
                ->limit(8)
                ->get(self::PRODUCT_CARD_COLUMNS);
        });

        return response()->json([
            'html' => view('components.frontend.partials.product-grid-items', [
                'products' => $latestProducts,
                'cardClass' => 'swiper-slide',
                'emptyHtml' => '<p class="swiper-slide">No products are available right now.</p>',
            ])->render(),
            'count' => $latestProducts->count(),
        ]);
    }

    private function reelsSection(): JsonResponse
    {
        $reelProducts = $this->rememberCollection('frontend.home.reels', function (): Collection {
            return Product::query()
                ->where('status', 'published')
                ->whereNotNull('videos')
                ->where('videos', '!=', '[]')
                ->latest()
                ->limit(12)
                ->get([
                    'id',
                    'name',
                    'title_name',
                    'slug',
                    'seo_slug',
                    'canonical_url',
                    'videos',
                    'primary_image',
                    'additional_images',
                    'regular_price',
                    'sale_price',
                    'description',
                    'short_description',
                    'sku',
                    'brand',
                    'weight',
                ])
                ->map(function (Product $product): ?array {
                    $videoPath = collect($product->videos)->first(
                        fn ($path): bool => is_string($path) && Storage::disk('public')->exists($path)
                    );

                    if (! $videoPath) {
                        return null;
                    }

                    $imagePaths = array_filter(
                        array_merge([$product->primary_image], $product->additional_images ?? []),
                        fn ($path): bool => is_string($path) && Storage::disk('public')->exists($path)
                    );
                    $regularPrice = (float) $product->regular_price;
                    $salePrice = (float) $product->sale_price;
                    $hasDiscount = $product->sale_price !== null && $regularPrice > 0 && $salePrice < $regularPrice;

                    return [
                        'id' => $product->id,
                        'title' => $product->title_name ?: $product->name,
                        'price' => $hasDiscount ? $salePrice : $regularPrice,
                        'oldPrice' => $hasDiscount ? $regularPrice : null,
                        'video' => Storage::disk('public')->url($videoPath),
                        'productUrl' => route('customer.product', $product->publicSlug()),
                        'images' => array_values(array_map(fn ($path): string => Storage::disk('public')->url($path), $imagePaths)),
                        'description' => trim(strip_tags((string) ($product->description ?: $product->short_description))),
                        'specifications' => array_values(array_filter([
                            $product->sku ? 'SKU: '.$product->sku : null,
                            $product->brand ? 'Brand: '.$product->brand : null,
                            $product->weight ? 'Weight: '.$product->weight : null,
                        ])),
                        'highlights' => [],
                    ];
                })
                ->filter()
                ->values();
        });

        return response()->json([
            'products' => $reelProducts,
            'has_reels' => $reelProducts->isNotEmpty(),
        ]);
    }

    private function getBestSellerProducts(): Collection
    {
        return $this->rememberCollection('frontend.home.best_sellers', function (): Collection {
            $latestProductIds = Product::query()
                ->where('status', 'published')
                ->latest()
                ->limit(8)
                ->pluck('id')
                ->all();

            $bestSellerIds = OrderItem::query()
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.payment_status', 'paid')
                ->whereNotNull('order_items.product_id')
                ->whereNotIn('order_items.product_id', $latestProductIds)
                ->selectRaw('order_items.product_id, SUM(order_items.line_total) as sales_total')
                ->groupBy('order_items.product_id')
                ->orderByDesc('sales_total')
                ->limit(6)
                ->pluck('order_items.product_id')
                ->all();

            $bestSellers = Product::query()
                ->where('status', 'published')
                ->whereIn('id', $bestSellerIds)
                ->get(self::PRODUCT_CARD_COLUMNS)
                ->sortBy(fn (Product $product): int => (int) array_search($product->id, $bestSellerIds, true))
                ->values();

            if ($bestSellers->count() < 6) {
                $excludedProductIds = array_merge($latestProductIds, $bestSellerIds);
                $bestSellers = $bestSellers->concat(
                    Product::query()
                        ->where('status', 'published')
                        ->whereNotIn('id', $excludedProductIds)
                        ->latest()
                        ->limit(6 - $bestSellers->count())
                        ->get(self::PRODUCT_CARD_COLUMNS)
                );
            }

            return $bestSellers;
        });
    }

    private function rememberCollection(string $key, Closure $callback): Collection
    {
        $cached = Cache::get($key);

        if ($cached !== null && ! $cached instanceof Collection) {
            Cache::forget($key);
        }

        return Cache::remember($key, now()->addMinutes(10), $callback);
    }
}
