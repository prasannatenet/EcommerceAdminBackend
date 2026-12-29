<?php

namespace App\Http\Controllers;

use App\Models\CartSession;
use App\Models\Category;
use App\Models\CustomerEvent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CustomerShoppingController extends Controller
{
    public function catalog(Request $request): View
    {
        $data = $request->validate(['category' => ['nullable', 'integer', 'exists:categories,id']]);
        $category = isset($data['category']) ? Category::query()->findOrFail($data['category']) : null;
        $products = Product::query()
            ->where('status', 'published')
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->orderBy('name')
            ->paginate(18)
            ->withQueryString();

        return view('frontend.customer-shop', compact('products', 'category'));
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
        $reviews = $product->reviews()->with('user:id,name')->latest()->limit(5)->get();
        $relatedProducts = Product::query()
            ->where('status', 'published')
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($query) => $query->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id]))
            ->orderBy('name')
            ->limit(8)
            ->get();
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
                ->get()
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
                ->get()
                ->sortBy(fn (Product $crossSellProduct): int => array_search($crossSellProduct->name, $crossSellNames, true))
                ->values();
        $coupons = DB::table('coupons')
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn ($query) => $query->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'))
            ->orderByDesc('id')
            ->limit(2)
            ->get();
        $user = $this->customer();
        $sessionId = $request->session()->getId();
        $seenRecently = CustomerEvent::query()->where('event_type', 'product_view')->where('product_id', $product->id)
            ->where(fn ($query) => $user ? $query->where('user_id', $user->id) : $query->where('session_id', $sessionId))
            ->where('occurred_at', '>=', now()->subMinutes(30))->exists();
        if (! $seenRecently) {
            CustomerEvent::record($request, $user, 'product_view', details: ['product_id' => $product->id, 'price' => $product->sale_price]);
        }

        return view('frontend.customer-product', compact('product', 'images', 'isAvailable', 'reviews', 'relatedProducts', 'upsellProducts', 'crossSellProducts', 'coupons', 'productUrl', 'canonicalUrl', 'metaTitle', 'metaDescription', 'ogImageUrl', 'twitterImageUrl', 'schema'));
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

        return view('frontend.customer-cart', compact('cart', 'products'));
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id'], 'quantity' => ['required', 'integer', 'min:1', 'max:999'], 'intent' => ['nullable', 'in:checkout']]);
        $product = Product::query()->whereKey($data['product_id'])->where('status', 'published')->firstOrFail();
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $cart[$product->id] = min(999, ($cart[$product->id] ?? 0) + $data['quantity']);
        $this->saveCart($request, $user, $cart);
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), $cart);
        CustomerEvent::record($request, $user, 'add_to_cart', details: ['product_id' => $product->id, 'cart_session_id' => $cartSession->id, 'quantity' => $data['quantity'], 'price' => $product->sale_price, 'total' => round((float) $product->sale_price * $data['quantity'], 2)]);

        return ($data['intent'] ?? null) === 'checkout'
            ? redirect()->route('customer.checkout.show')
            : back()->with('success', 'Product added to cart.');
    }

    public function updateCart(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);
        $user = $this->customer();
        $cart = $this->cartContents($request, $user);
        $before = $cart[$product->id] ?? 0;
        abort_if($before === 0, 404);
        if ($data['quantity'] === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $data['quantity'];
        }
        $this->saveCart($request, $user, $cart);
        $cartSession = CartSession::synchronize($user, $request->session()->getId(), $cart);
        $event = $data['quantity'] === 0 ? 'remove_from_cart' : ($data['quantity'] > $before ? 'quantity_increased' : 'quantity_decreased');
        CustomerEvent::record($request, $user, $event, details: ['product_id' => $product->id, 'cart_session_id' => $cartSession->id, 'quantity' => $data['quantity'], 'price' => $product->sale_price, 'total' => round((float) $product->sale_price * $data['quantity'], 2)]);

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

    public function addToWishlist(Request $request, Product $product): RedirectResponse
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

        return back()->with('success', 'Product saved to wishlist.');
    }

    public function wishlist(Request $request): View
    {
        $user = $this->customer();
        $productIds = $user
            ? DB::table('customer_wishlist_items')->where('user_id', $user->id)->pluck('product_id')->all()
            : $request->session()->get('wishlist', []);
        $products = Product::query()->whereIn('id', $productIds)->get();

        return view('frontend.customer-wishlist', compact('products'));
    }

    public function removeFromWishlist(Request $request, Product $product): RedirectResponse
    {
        $user = $this->customer();
        if ($user) {
            DB::table('customer_wishlist_items')->where('user_id', $user->id)->where('product_id', $product->id)->delete();
        } else {
            $request->session()->put('wishlist', array_values(array_filter($request->session()->get('wishlist', []), fn ($id): bool => (int) $id !== $product->id)));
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
