<!doctype html>
<html lang="en">
<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Explore the full Vasuh Jewels collection and find your next favourite piece.">
    <link rel="canonical" href="{{ $category ? route('customer.shop', ['category' => $category->id]) : route('customer.shop') }}">
    <title>{{ $category?->name ? $category->name.' | ' : '' }}Shop All | Vasuh Jewels</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}?v={{ filemtime(public_path('frontend/css/style.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-cart-icons.css') }}?v={{ filemtime(public_path('frontend/css/mobile-cart-icons.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/shop.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main>
        <section class="shop-all">
            <div class="container">
                <nav class="shop-all__crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
                    @if ($category)
                        <a href="{{ route('customer.shop') }}">Shop All</a><span aria-hidden="true">/</span><span>{{ $category->name }}</span>
                    @else
                        <span>Shop All</span>
                    @endif
                </nav>

                <div class="shop-all__heading">
                    <div>
                        <span class="shop-all__eyebrow">THE VASUH COLLECTION</span>
                        <h1>{{ $category?->name ?? 'Shop All' }}</h1>
                        <p>Discover pieces made to bring a little more joy to every moment.</p>
                    </div>
                    <a class="shop-all__categories-link" href="{{ route('customer.categories') }}">Browse categories <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                </div>

                <div class="shop-all__layout">
                    <aside class="shop-all__filters" aria-labelledby="shop-all-filter-heading">
                        <h2 id="shop-all-filter-heading">Filter &amp; Sort</h2>
                        <form method="GET" action="{{ route('customer.shop') }}" data-ajax-filter-form>
                            <div class="shop-all__filter-group">
                                <label for="shop-search">Search products</label>
                                <input class="shop-all__input" id="shop-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Product name">
                            </div>
                            <div class="shop-all__filter-group">
                                <label for="shop-category">Category</label>
                                <select class="shop-all__select" id="shop-category" name="category">
                                    <option value="">All categories</option>
                                    @foreach ($filterCategories as $filterCategory)
                                        <option value="{{ $filterCategory->id }}" @selected((string) ($filters['category'] ?? '') === (string) $filterCategory->id)>{{ $filterCategory->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="shop-all__filter-group">
                                <span class="shop-all__filter-label">Price range (₹)</span>
                                <div class="shop-all__price-fields">
                                    <input class="shop-all__input" name="min_price" type="number" min="0" step="0.01" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min" aria-label="Minimum price">
                                    <input class="shop-all__input" name="max_price" type="number" min="0" step="0.01" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max" aria-label="Maximum price">
                                </div>
                            </div>
                            <div class="shop-all__filter-group">
                                <label for="shop-sort">Sort by</label>
                                <select class="shop-all__select" id="shop-sort" name="sort">
                                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest first</option>
                                    <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Name</option>
                                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                                </select>
                            </div>
                            <div class="shop-all__filter-group">
                                <label class="shop-all__check"><input type="checkbox" name="in_stock" value="1" @checked(filter_var($filters['in_stock'] ?? false, FILTER_VALIDATE_BOOL))> In stock only</label>
                            </div>
                            <div class="shop-all__filter-actions">
                                <button class="shop-all__apply" type="submit">Apply filters</button>
                                <a class="shop-all__clear" href="{{ route('customer.shop') }}">Clear filters</a>
                            </div>
                        </form>
                    </aside>

                    <div class="shop-all__results" data-infinite-listing data-next-page-url="{{ $products->nextPageUrl() ?? '' }}" data-has-more="{{ $products->hasMorePages() ? 'true' : 'false' }}">
                        <div class="shop-all__results-heading">
                            <p data-results-total><strong>{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('piece', $products->total()) }} found</p>
                            <span data-results-summary data-first-item="{{ $products->firstItem() ?? 0 }}">Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }}</span>
                        </div>
                        <div class="shop-all__grid" data-infinite-grid>
                            @forelse ($products as $product)
                                <x-frontend.product-card :product="$product" card-class="shop-all__product" />
                            @empty
                                <div class="shop-all__empty"><span class="material-symbols-outlined" aria-hidden="true">search_off</span><h2>No products found</h2><p>Try changing your filters or clearing them to browse the full collection.</p><a href="{{ route('customer.shop') }}">Clear filters</a></div>
                            @endforelse
                        </div>

                        <div class="shop-all__infinite-loader" data-infinite-loader hidden style="text-align:center;padding:2rem 0;color:#6e625e;font-size:1.4rem;">Loading more pieces...</div>
                        <div class="shop-all__infinite-status" data-infinite-status hidden style="text-align:center;padding:1.2rem 0;color:#6e625e;font-size:1.35rem;"></div>
                        <div class="shop-all__infinite-sentinel" data-infinite-sentinel style="height:1px;" @if (! $products->hasMorePages()) hidden @endif></div>

                        <div data-pagination-slot>
                            @include('components.frontend.partials.pagination', [
                                'paginator' => $products,
                                'navClass' => 'shop-all__pagination',
                                'pageClass' => 'shop-all__page',
                                'ellipsisClass' => 'shop-all__ellipsis',
                            ])
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('components.frontend.footer')
    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item" href="{{ route('home') }}"><span class="material-symbols-outlined" aria-hidden="true">home</span><span>Home</span></a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.wishlist') }}" data-store-drawer-open="wishlist" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined" aria-hidden="true">favorite</span><span>Wishlist</span></a>
        <a class="mobile-bottom-nav-item" href="{{ auth('web')->check() ? route('customer.account') : route('customer.login') }}" @guest('web') data-open-auth @endguest><span class="material-symbols-outlined" aria-hidden="true">person</span><span>My Account</span></a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.cart') }}" data-store-drawer-open="cart" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span><span>Cart</span></a>
    </nav>
    <script src="{{ asset('frontend/js/header.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    <script src="{{ asset('frontend/js/productCard.js') }}?v={{ filemtime(public_path('frontend/js/productCard.js')) }}" defer></script>
    <script src="{{ asset('frontend/js/frontend-optimizer.js') }}?v={{ filemtime(public_path('frontend/js/frontend-optimizer.js')) }}" defer></script>
</body>
</html>
