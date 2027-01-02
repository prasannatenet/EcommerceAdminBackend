<!doctype html>
<html lang="en">
<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="{{ route('customer.category', ['category' => $category->slug]) }}">
    <title>{{ $category->name }} | Vasuh Jewels</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}?v={{ filemtime(public_path('frontend/css/style.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-cart-icons.css') }}?v={{ filemtime(public_path('frontend/css/mobile-cart-icons.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <style>
        .category-products { padding: 4rem 0 7rem; background: #faf8f5; }
        .category-products__crumbs { display: flex; align-items: center; gap: .7rem; color: #897d77; font-size: 1.3rem; }
        .category-products__crumbs a { color: var(--color-primary, #67201b); text-decoration: none; }
        .category-products__heading { display: flex; align-items: end; justify-content: space-between; gap: 2rem; margin: 2rem 0 3rem; padding-bottom: 2rem; border-bottom: 1px solid #e6ddd7; }
        .category-products__eyebrow { color: var(--color-primary, #67201b); font-size: 1.2rem; font-weight: 700; letter-spacing: .18em; }
        .category-products__heading h1 { margin: .5rem 0; color: var(--color-primary-dark, #67201b); font-size: clamp(3.5rem, 6vw, 6rem); font-weight: 400; }
        .category-products__heading p { margin: 0; color: #6e625e; font-size: 1.4rem; }
        .category-products__all-link { display: inline-flex; align-items: center; gap: .7rem; flex: 0 0 auto; padding: 1.2rem 1.8rem; border: 1px solid var(--color-primary-dark, #67201b); border-radius: 99rem; color: var(--color-primary-dark, #67201b); font-size: 1.3rem; font-weight: 600; text-decoration: none; }
        .category-products__layout { display: grid; grid-template-columns: 25rem minmax(0, 1fr); align-items: start; gap: 2.4rem; }
        .category-products__filters { position: sticky; top: 2rem; padding: 2rem; border: 1px solid #e8dfd9; border-radius: 1.2rem; background: #fff; }
        .category-products__filters h2 { margin: 0 0 1.8rem; color: var(--color-primary-dark, #67201b); font-size: 2.8rem; font-weight: 400; }
        .category-products__filter-group { display: grid; gap: .8rem; margin-bottom: 1.8rem; }
        .category-products__filter-label { color: #4d413c; font-size: 1.3rem; font-weight: 600; }
        .category-products__input, .category-products__select { width: 100%; min-height: 4.2rem; padding: 0 1.1rem; border: 1px solid #ded5cf; border-radius: .6rem; background: #fff; color: #312724; font: inherit; font-size: 1.3rem; }
        .category-products__price-fields { display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; }
        .category-products__check { display: flex; align-items: center; gap: .8rem; color: #4d413c; font-size: 1.3rem; }
        .category-products__check input { width: 1.7rem; height: 1.7rem; accent-color: var(--color-primary-dark, #67201b); }
        .category-products__filter-actions { display: grid; gap: .8rem; }
        .category-products__apply { min-height: 4.4rem; border: 1px solid var(--color-primary-dark, #67201b); border-radius: .6rem; background: var(--color-primary-dark, #67201b); color: #fff; font: inherit; font-size: 1.35rem; font-weight: 600; cursor: pointer; }
        .category-products__clear { padding: .8rem; color: var(--color-primary-dark, #67201b); font-size: 1.3rem; text-align: center; text-decoration: none; }
        .category-products__results { min-width: 0; }
        .category-products__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2rem; }
        .category-products__card { min-width: 0; }
        .category-products__empty { grid-column: 1 / -1; padding: 5rem 2rem; color: #6e625e; text-align: center; }
        .category-products__pagination { display: flex; align-items: center; justify-content: center; gap: .7rem; margin-top: 3rem; }
        .category-products__page { display: inline-grid; min-width: 4rem; height: 4rem; padding: 0 .8rem; place-items: center; border: 1px solid #e6ddd7; border-radius: 50%; background: #fff; color: var(--color-primary-dark, #67201b); font-size: 1.4rem; text-decoration: none; transition: background .2s ease, color .2s ease, border-color .2s ease; }
        .category-products__page:hover { border-color: var(--color-primary-dark, #67201b); }
        .category-products__page[aria-current="page"] { border-color: var(--color-primary-dark, #67201b); background: var(--color-primary-dark, #67201b); color: #fff; }
        .category-products__page[aria-disabled="true"] { color: #aaa09a; cursor: not-allowed; }
        .category-products__ellipsis { padding: 0 .4rem; color: #897d77; }
        @media (max-width: 1050px) { .category-products__layout { grid-template-columns: 22rem minmax(0, 1fr); gap: 1.6rem; } .category-products__grid { gap: 1.4rem; } }
        @media (max-width: 800px) { .category-products__layout { grid-template-columns: 1fr; } .category-products__filters { position: static; } .category-products__filters form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 1.2rem; } .category-products__filters h2, .category-products__filter-actions { grid-column: 1 / -1; } }
        @media (max-width: 650px) { .category-products { padding: 2.5rem 0 5rem; } .category-products__heading { align-items: flex-start; flex-direction: column; margin: 1.5rem 0 2rem; } .category-products__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.2rem; } .category-products__filters form { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main>
        <section class="category-products">
            <div class="container">
                <nav class="category-products__crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
                    <a href="{{ route('customer.categories') }}">Categories</a><span aria-hidden="true">/</span>
                    <span>{{ $category->name }}</span>
                </nav>
                <div class="category-products__heading">
                    <div>
                        <span class="category-products__eyebrow">CURATED FOR YOU</span>
                        <h1>{{ $category->name }}</h1>
                        <p>{{ $products->total() }} {{ \Illuminate\Support\Str::plural('piece', $products->total()) }} in this collection</p>
                    </div>
                    <a class="category-products__all-link" href="{{ route('customer.categories') }}">Explore all categories <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
                </div>

                <div class="category-products__layout">
                    <aside class="category-products__filters" aria-labelledby="category-filter-heading">
                        <h2 id="category-filter-heading">Filter &amp; Sort</h2>
                        <form method="GET" action="{{ route('customer.category', ['category' => $category->slug]) }}" data-ajax-filter-form>
                            <div class="category-products__filter-group">
                                <label class="category-products__filter-label" for="category-search">Search this collection</label>
                                <input class="category-products__input" id="category-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Product name">
                            </div>
                            <div class="category-products__filter-group">
                                <span class="category-products__filter-label">Price range (₹)</span>
                                <div class="category-products__price-fields">
                                    <input class="category-products__input" name="min_price" type="number" min="0" step="0.01" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min" aria-label="Minimum price">
                                    <input class="category-products__input" name="max_price" type="number" min="0" step="0.01" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max" aria-label="Maximum price">
                                </div>
                            </div>
                            <div class="category-products__filter-group">
                                <label class="category-products__filter-label" for="category-sort">Sort by</label>
                                <select class="category-products__select" id="category-sort" name="sort">
                                    <option value="name" @selected(($filters['sort'] ?? 'name') === 'name')>Name</option>
                                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                                    <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>Newest</option>
                                </select>
                            </div>
                            <div class="category-products__filter-group">
                                <label class="category-products__check"><input type="checkbox" name="in_stock" value="1" @checked(filter_var($filters['in_stock'] ?? false, FILTER_VALIDATE_BOOL))> In stock only</label>
                            </div>
                            <div class="category-products__filter-actions">
                                <button class="category-products__apply" type="submit">Apply filters</button>
                                <a class="category-products__clear" href="{{ route('customer.category', ['category' => $category->slug]) }}">Clear filters</a>
                            </div>
                        </form>
                    </aside>

                    <div class="category-products__results" data-infinite-listing data-next-page-url="{{ $products->nextPageUrl() ?? '' }}" data-has-more="{{ $products->hasMorePages() ? 'true' : 'false' }}">
                        <div class="category-products__grid" data-infinite-grid>
                    @forelse ($products as $product)
                        <x-frontend.product-card :product="$product" card-class="category-products__card" />
                    @empty
                        <p class="category-products__empty">No active products are available in this category yet. <a href="{{ route('customer.categories') }}">Explore other categories</a>.</p>
                    @endforelse
                        </div>
                        <div class="category-products__infinite-loader" data-infinite-loader hidden style="text-align:center;padding:2rem 0;color:#6e625e;font-size:1.4rem;">Loading more pieces...</div>
                        <div class="category-products__infinite-status" data-infinite-status hidden style="text-align:center;padding:1.2rem 0;color:#6e625e;font-size:1.35rem;"></div>
                        <div class="category-products__infinite-sentinel" data-infinite-sentinel style="height:1px;" @if (! $products->hasMorePages()) hidden @endif></div>
                        <div data-pagination-slot>
                            @include('components.frontend.partials.pagination', [
                                'paginator' => $products,
                                'navClass' => 'category-products__pagination',
                                'pageClass' => 'category-products__page',
                                'ellipsisClass' => 'category-products__ellipsis',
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
