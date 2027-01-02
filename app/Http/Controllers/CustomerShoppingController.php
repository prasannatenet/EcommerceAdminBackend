<?php

namespace App\Http\Controllers;

use App\Models\CartSession;
use App\Models\Category;
use App\Models\CustomerEvent;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerShoppingController extends Controller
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

    public function category(Request $request, string $category): View|RedirectResponse|JsonResponse
    {
        $requestedCategory = $category;
        $category = Category::query()->where('slug', $requestedCategory)->first();

        if ($category === null && ctype_digit($requestedCategory)) {
            $category = Category::query()->findOrFail((int) $requestedCategory);

            return redirect()->route('customer.category', ['category' => $category->slug], 301);
        }

        abort_if($category === null, 404);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:name,price_asc,price_desc,newest'],
            'in_stock' => ['nullable', 'boolean'],
        ]);

        $productsQuery = Product::query()
            ->where('status', 'published')
            ->where('category_id', $category->id);

        if (filled($filters['search'] ?? null)) {
            $productsQuery->whereLike('name', '%'.$filters['search'].'%');
        }

        foreach (['min_price' => '>=', 'max_price' => '<='] as $field => $operator) {
            if (isset($filters[$field])) {
                $productsQuery->whereRaw(
                    "CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END {$operator} ?",
                    [(float) $filters[$field]],
                );
            }
        }

        if (filter_var($filters['in_stock'] ?? false, FILTER_VALIDATE_BOOL)) {
            $productsQuery->where(function ($query): void {
                $query->where('manage_stock', false)->orWhere('stock_quantity', '>', 0);
            });
        }

        match ($filters['sort'] ?? 'name') {
            'price_asc' => $productsQuery->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END ASC'),
            'price_desc' => $productsQuery->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END DESC'),
            'newest' => $productsQuery->latest(),
            default => $productsQuery->orderBy('name'),
        };

        $products = $productsQuery->select(self::PRODUCT_CARD_COLUMNS)->paginate(12)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return $this->listingJsonResponse(
                $products,
                'category-products__card',
                '<p class="category-products__empty">No active products are available in this category yet. <a href="'.e(route('customer.categories')).'">Explore other categories</a>.</p>',
                'category-products__pagination',
                'category-products__page',
                'category-products__ellipsis',
            );
        }

        return view('frontend.category', compact('category', 'products', 'filters'));
    }

    public function catalog(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'sort' => ['nullable', 'in:name,price_asc,price_desc,newest'],
            'in_stock' => ['nullable', 'boolean'],
        ]);

        $category = isset($filters['category']) ? Category::query()->findOrFail($filters['category']) : null;
        $productsQuery = Product::query()
            ->where('status', 'published')
            ->when($category, fn ($query) => $query->where('category_id', $category->id));

        if (filled($filters['search'] ?? null)) {
            $productsQuery->whereLike('name', '%'.$filters['search'].'%');
        }

        foreach (['min_price' => '>=', 'max_price' => '<='] as $field => $operator) {
            if (isset($filters[$field])) {
                $productsQuery->whereRaw(
                    "CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END {$operator} ?",
                    [(float) $filters[$field]],
                );
            }
        }

        if (filter_var($filters['in_stock'] ?? false, FILTER_VALIDATE_BOOL)) {
            $productsQuery->where(function ($query): void {
                $query->where('manage_stock', false)->orWhere('stock_quantity', '>', 0);
            });
        }

        match ($filters['sort'] ?? 'newest') {
            'name' => $productsQuery->orderBy('name'),
            'price_asc' => $productsQuery->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END ASC'),
            'price_desc' => $productsQuery->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price > 0 AND sale_price < regular_price THEN sale_price ELSE regular_price END DESC'),
            'newest' => $productsQuery->latest(),
            default => $productsQuery->latest(),
        };

        $products = $productsQuery->select(self::PRODUCT_CARD_COLUMNS)->paginate(12)->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return $this->listingJsonResponse(
                $products,
                'shop-all__product',
                '<div class="shop-all__empty"><span class="material-symbols-outlined" aria-hidden="true">search_off</span><h2>No products found</h2><p>Try changing your filters or clearing them to browse the full collection.</p><a href="'.e(route('customer.shop')).'">Clear filters</a></div>',
                'shop-all__pagination',
                'shop-all__page',
                'shop-all__ellipsis',
            );
        }

        $cachedCategories = Cache::get('frontend.shop.categories');
        if (! $cachedCategories instanceof Collection || $cachedCategories->contains(fn ($item): bool => ! $item instanceof Category)) {
            Cache::forget('frontend.shop.categories');
        }

        $filterCategories = Cache::remember('frontend.shop.categories', now()->addMinutes(10), function (): Collection {
            return Category::query()
                ->whereHas('products', fn ($query) => $query->where('status', 'published'))
                ->orderBy('name')
                ->get(['id', 'name']);
        });

        return view('frontend.shop', compact('products', 'category', 'filterCategories', 'filters'));
    }

    public function product(Request $request, string $product): View|RedirectResponse
    {
        $requestedProduct = $product;
        $product = Product::query()
            ->where('canonical_url', url('/'.$requestedProduct))
            ->orWhere('seo_slug', $requestedProduct)
            ->orWhere('slug', $requestedProduct)
            ->when(ctype_digit($requestedProduct), fn ($query) => $query->orWhereKey((int) $requestedProduct))
            ->first();
        if ($product === null) {
            $redirectProductId = DB::table('product_seo_slug_redirects')->where('slug', $requestedProduct)->value('product_id');
            $product = Product::query()->findOrFail($redirectProductId);
        }
        abort_unless($product->status === 'published', 404);
        if ($requestedProduct !== $product->publicSlug()) {
            return redirect()->route('customer.product', $product->publicSlug(), 301);
        }
        $product->loadCount('reviews')->loadAvg('reviews', 'rating');
        $images = array_values(array_filter(array_merge(
            [$product->primary_image],
            $product->additional_images ?? [],
        ), fn (mixed $image): bool => is_string($image) && $image !== ''));
        $deliverySettings = Setting::query()
            ->where('scope', 'shop')
            ->whereIn('key', ['shipping_charge', 'free_shipping_threshold'])
            ->pluck('value', 'key');
        $shippingCharge = (float) ($deliverySettings['shipping_charge'] ?? 0);
        $freeDeliveryThreshold = (float) ($deliverySettings['free_shipping_threshold'] ?? 0);
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $cartSubtotal = Product::query()
            ->whereIn('id', array_keys($cart))
            ->get(['id', 'sale_price'])
            ->sum(fn (Product $cartProduct): float => (float) $cartProduct->sale_price * ($cart[$cartProduct->id] ?? 0));
        $isAvailable = ! $product->manage_stock || $product->stock_quantity > 0;
        $productUrl = route('customer.product', $product->publicSlug());
        $canonicalUrl = $productUrl;
        $metaTitle = $product->meta_title ?: $product->name;
        $metaDescription = $product->meta_description ?: ($product->short_description ?: strip_tags((string) $product->description));
        $metaDescription = trim(preg_replace('/\s+/', ' ', $metaDescription) ?: $product->name);
        $imageUrl = $product->primary_image ? asset('storage/'.$product->primary_image) : null;
        $ogImageUrl = $product->og_image ? asset('storage/'.$product->og_image) : $imageUrl;
        $twitterImageUrl = $product->twitter_image ? asset('storage/'.$product->twitter_image) : $ogImageUrl;
        $schema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $metaDescription,
            'url' => $productUrl,
            'image' => $imageUrl,
            'sku' => $product->sku,
            'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand] : null,
            'offers' => [
                '@type' => 'Offer', 'url' => $productUrl, 'priceCurrency' => 'INR',
                'price' => (string) $product->sale_price,
                'availability' => $isAvailable ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ], fn ($value): bool => $value !== null);
        $reviews = $product->reviews()->with('user:id,name')->latest()->paginate(5);
        $relatedProducts = Product::query()
            ->where('status', 'published')
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($query) => $query->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id]))
            ->orderBy('name')
            ->limit(8)
            ->get(self::PRODUCT_CARD_COLUMNS);
        $upsellNames = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $product->upsell_search ?? '')),
            fn (string $name): bool => $name !== '',
        )));
        $upsellProducts = $upsellNames === []
            ? collect()
            : Product::query()
                ->where('status', 'published')
                ->where('id', '!=', $product->id)
                ->whereIn('name', $upsellNames)
                ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
                ->get(self::PRODUCT_CARD_COLUMNS)
                ->sortBy(fn (Product $upsellProduct): int => array_search($upsellProduct->name, $upsellNames, true))
                ->values();
        $crossSellNames = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $product->cross_sell_search ?? '')),
            fn (string $name): bool => $name !== '',
        )));
        $crossSellCategoryId = $product->cross_sell_category
            ? (ctype_digit($product->cross_sell_category)
                ? (int) $product->cross_sell_category
                : Category::query()->where('name', $product->cross_sell_category)->value('id'))
            : null;
        $crossSellProducts = $crossSellNames === []
            ? collect()
            : Product::query()
                ->where('status', 'published')
                ->where('id', '!=', $product->id)
                ->whereIn('name', $crossSellNames)
                ->when($crossSellCategoryId, fn ($query) => $query->where('category_id', $crossSellCategoryId))
                ->get(self::PRODUCT_CARD_COLUMNS)
                ->sortBy(fn (Product $crossSellProduct): int => array_search($crossSellProduct->name, $crossSellNames, true))
                ->values();
        $recentlyViewedIds = array_values(array_filter(
            (array) $request->session()->get('recently_viewed_product_ids', []),
            fn (mixed $id): bool => is_int($id) && $id !== $product->id,
        ));
        $recentlyViewedProducts = $recentlyViewedIds === []
            ? collect()
            : Product::query()
                ->where('status', 'published')
                ->whereIn('id', $recentlyViewedIds)
                ->get(self::PRODUCT_CARD_COLUMNS)
                ->sortBy(fn (Product $viewedProduct): int => array_search($viewedProduct->id, $recentlyViewedIds, true))
                ->take(8)
                ->values();
        $request->session()->put('recently_viewed_product_ids', array_slice([$product->id, ...$recentlyViewedIds], 0, 12));
        $coupons = DB::table('coupons')
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn ($query) => $query->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'))
            ->orderByDesc('id')
            ->get();
        $sessionId = $request->session()->getId();
        $seenRecently = CustomerEvent::query()->where('event_type', 'product_view')->where('product_id', $product->id)
            ->where(fn ($query) => $user ? $query->where('user_id', $user->id) : $query->where('session_id', $sessionId))
            ->where('occurred_at', '>=', now()->subMinutes(30))->exists();
        if (! $seenRecently) {
            CustomerEvent::record($request, $user, 'product_view', details: ['product_id' => $product->id, 'price' => $product->sale_price]);
        }

        return view('frontend.product_detail', compact('product', 'images', 'isAvailable', 'reviews', 'relatedProducts', 'recentlyViewedProducts', 'upsellProducts', 'crossSellProducts', 'coupons', 'shippingCharge', 'freeDeliveryThreshold', 'cartSubtotal', 'productUrl', 'canonicalUrl', 'metaTitle', 'metaDescription', 'ogImageUrl', 'twitterImageUrl', 'schema'));
    }

    public function legacyProduct(string $product): RedirectResponse
    {
        $existingProduct = Product::query()
            ->where('canonical_url', url('/'.$product))
            ->orWhere('seo_slug', $product)
            ->orWhere('slug', $product)
            ->when(ctype_digit($product), fn ($query) => $query->orWhereKey((int) $product))
            ->firstOrFail();
        abort_unless($existingProduct->status === 'published', 404);

        return redirect()->route('customer.product', $existingProduct->publicSlug(), 301);
    }

    public function cart(Request $request): View
    {
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        return view('frontend.cart', compact('cart', 'products'));
    }

    public function drawerData(Request $request): JsonResponse
    {
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $cartProducts = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartItems = collect($cart)
            ->map(function (int $quantity, int $productId) use ($cartProducts): ?array {
                $product = $cartProducts->get($productId);
                if (! $product) {
                    return null;
                }

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image' => $product->primary_image ? asset('storage/'.$product->primary_image) : null,
                    'url' => route('customer.product', $product->publicSlug()),
                    'price' => (float) $product->sale_price,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->sale_price * $quantity,
                    'remove_url' => route('customer.cart.update', $product),
                ];
            })
            ->filter()
            ->values();
        $wishlistProductIds = $user
            ? DB::table('customer_wishlist_items')->where('user_id', $user->id)->pluck('product_id')->all()
            : $request->session()->get('wishlist', []);
        $wishlistItems = Product::query()
            ->where('status', 'published')
            ->whereIn('id', $wishlistProductIds)
            ->get()
            ->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'image' => $product->primary_image ? asset('storage/'.$product->primary_image) : null,
                'url' => route('customer.product', $product->publicSlug()),
                'price' => (float) $product->sale_price,
                'remove_url' => route('customer.wishlist.remove', $product),
            ])
            ->values();

        return response()->json([
            'cart' => [
                'items' => $cartItems,
                'count' => $cartItems->sum('quantity'),
                'subtotal' => $cartItems->sum('line_total'),
            ],
            'wishlist' => [
                'items' => $wishlistItems,
                'count' => $wishlistItems->count(),
            ],
        ]);
    }

    public function addToCart(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id'], 'quantity' => ['required', 'integer', 'min:1', 'max:999'], 'intent' => ['nullable', 'in:checkout']]);
        $product = Product::query()->whereKey($data['product_id'])->where('status', 'published')->firstOrFail();
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $quantity = min(999, ($cart[$product->id] ?? 0) + $data['quantity']);
        if ($product->manage_stock && $quantity > $product->stock_quantity) {
            throw ValidationException::withMessages(['quantity' => $product->stock_quantity < 1
                ? 'This product is out of stock.'
                : 'Only '.$product->stock_quantity.' items are available.']);
        }
        $cart[$product->id] = $quantity;
        $this->saveCart($request, $user, $cart);
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), $cart);
        CustomerEvent::record($request, $user, 'add_to_cart', details: ['product_id' => $product->id, 'cart_session_id' => $cartSession->id, 'quantity' => $data['quantity'], 'price' => $product->sale_price, 'total' => round((float) $product->sale_price * $data['quantity'], 2)]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Product added to cart.', 'count' => array_sum($cart)]);
        }

        return ($data['intent'] ?? null) === 'checkout'
            ? redirect()->route('customer.checkout.show')
            : back()->with('success', 'Product added to cart.');
    }

    public function updateCart(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $before = $cart[$product->id] ?? 0;
        abort_if($before === 0, 404);
        if ($data['quantity'] > 0 && ($product->status !== 'published' || ($product->manage_stock && $data['quantity'] > $product->stock_quantity))) {
            throw ValidationException::withMessages(['quantity' => 'This product is unavailable in the requested quantity.']);
        }
        if ($data['quantity'] === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $data['quantity'];
        }
        $this->saveCart($request, $user, $cart);
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), $cart);
        $event = $data['quantity'] === 0 ? 'remove_from_cart' : ($data['quantity'] > $before ? 'quantity_increased' : 'quantity_decreased');
        CustomerEvent::record($request, $user, $event, details: ['product_id' => $product->id, 'cart_session_id' => $cartSession->id, 'quantity' => $data['quantity'], 'price' => $product->sale_price, 'total' => round((float) $product->sale_price * $data['quantity'], 2)]);

        if ($request->expectsJson()) {
            return response()->json(['message' => $data['quantity'] === 0 ? 'Product removed from cart.' : 'Cart quantity updated.']);
        }

        return redirect()->route('customer.cart');
    }

    public function clearCart(Request $request): RedirectResponse
    {
        $user = $this->customer();
        $this->saveCart($request, $user, []);
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), []);
        CustomerEvent::record($request, $user, 'cart_updated', ['cleared' => true], ['cart_session_id' => $cartSession->id]);

        return redirect()->route('customer.cart');
    }

    public function addToWishlist(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        abort_unless($product->status === 'published', 404);
        $user = $this->customer();
        if ($user) {
            DB::table('customer_wishlist_items')->insertOrIgnore(['user_id' => $user->id, 'product_id' => $product->id, 'created_at' => now(), 'updated_at' => now()]);
        } else {
            $wishlist = $request->session()->get('wishlist', []);
            $wishlist[] = $product->id;
            $request->session()->put('wishlist', array_values(array_unique($wishlist)));
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Product saved to wishlist.']);
        }

        return back()->with('success', 'Product saved to wishlist.');
    }

    public function wishlist(Request $request): View
    {
        $user = $this->customer();
        $productIds = $user
            ? DB::table('customer_wishlist_items')->where('user_id', $user->id)->pluck('product_id')->all()
            : $request->session()->get('wishlist', []);
        $products = Product::query()->whereIn('id', $productIds)->get();

        return view('frontend.wishlist', compact('products'));
    }

    public function removeFromWishlist(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $user = $this->customer();
        if ($user) {
            DB::table('customer_wishlist_items')->where('user_id', $user->id)->where('product_id', $product->id)->delete();
        } else {
            $request->session()->put('wishlist', array_values(array_filter($request->session()->get('wishlist', []), fn ($id): bool => (int) $id !== $product->id)));
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Product removed from wishlist.']);
        }

        return redirect()->route('customer.wishlist');
    }

    public function startCheckout(Request $request): RedirectResponse
    {
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        abort_if($cart === [], 422, 'Cart is empty.');
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), $cart);
        $cartSession->update(['checkout_started_at' => now()]);
        CustomerEvent::record($request, $user, 'checkout_started', ['item_count' => array_sum($cart)], ['cart_session_id' => $cartSession->id, 'total' => $cartSession->total]);

        return redirect()->route('customer.cart')->with('success', 'Checkout started.');
    }

    /** @return array<int, int> */
    private function cartContents(Request $request, ?User $user): array
    {
        if ($user) {
            return DB::table('customer_cart_items')->where('user_id', $user->id)->pluck('quantity', 'product_id')->mapWithKeys(fn ($quantity, $productId): array => [(int) $productId => (int) $quantity])->all();
        }

        return collect($request->session()->get('cart', []))->mapWithKeys(fn ($quantity, $productId): array => [(int) $productId => (int) $quantity])->all();
    }

    public function reviews(Product $product): JsonResponse
    {
        abort_unless($product->status === 'published', 404);

        $reviews = $product->reviews()->with('user:id,name')->latest()->paginate(5);

        return response()->json([
            'html' => view('components.frontend.partials.product-reviews', [
                'reviews' => $reviews,
                'productName' => $product->name,
            ])->render(),
            'current_page' => $reviews->currentPage(),
            'last_page' => $reviews->lastPage(),
            'has_more' => $reviews->hasMorePages(),
            'next_page_url' => $reviews->nextPageUrl(),
        ]);
    }

    /**
     * @param  LengthAwarePaginator<int, Product>  $products
     */
    private function listingJsonResponse(
        $products,
        string $cardClass,
        string $emptyHtml,
        string $navClass,
        string $pageClass,
        string $ellipsisClass,
    ): JsonResponse {
        return response()->json([
            'html' => view('components.frontend.partials.product-grid-items', [
                'products' => $products,
                'cardClass' => $cardClass,
                'emptyHtml' => $emptyHtml,
            ])->render(),
            'pagination_html' => view('components.frontend.partials.pagination', [
                'paginator' => $products,
                'navClass' => $navClass,
                'pageClass' => $pageClass,
                'ellipsisClass' => $ellipsisClass,
            ])->render(),
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'next_page_url' => $products->nextPageUrl(),
            'has_more' => $products->hasMorePages(),
            'total' => $products->total(),
            'first_item' => $products->firstItem() ?? 0,
            'last_item' => $products->lastItem() ?? 0,
            'product_ids' => $products->getCollection()->pluck('id')->all(),
        ]);
    }

    /** @param array<int, int> $cart */
    private function customer(): ?User
    {
        $user = Auth::guard('web')->user();
        abort_if($user && ! $user->is_active, 403);

        return $user;
    }

    private function saveCart(Request $request, ?User $user, array $cart): void
    {
        if (! $user) {
            $request->session()->put('cart', $cart);

            return;
        }

        DB::transaction(function () use ($user, $cart): void {
            DB::table('customer_cart_items')->where('user_id', $user->id)->whereNotIn('product_id', array_keys($cart))->delete();
            foreach ($cart as $productId => $quantity) {
                DB::table('customer_cart_items')->updateOrInsert(
                    ['user_id' => $user->id, 'product_id' => $productId, 'variation_key' => ''],
                    ['quantity' => $quantity, 'created_at' => now(), 'updated_at' => now()],
                );
            }
        });
    }
}
