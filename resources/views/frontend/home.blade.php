<!doctype html>
<html lang="en">

<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Standalone Vashu Jewels & Crafts header and footer">
    <title>Vashu Jewels &amp; Crafts | Header &amp; Footer</title>

    <!-- Material Icon and FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">
    </noscript>

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"></noscript>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}?v={{ filemtime(public_path('frontend/css/style.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-cart-icons.css') }}?v={{ filemtime(public_path('frontend/css/mobile-cart-icons.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/homeCategory.min.css') }}?v={{ filemtime(public_path('frontend/css/homeCategory.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/home-skeleton.min.css') }}?v={{ filemtime(public_path('frontend/css/home-skeleton.min.css')) }}">

    <link rel="preload" href="{{ asset('frontend/images/hero/slide_image_02.webp') }}" as="image" fetchpriority="high">
    <link rel="preload" href="{{ asset('frontend/images/hero/slide_video_01.mp4') }}" as="video" type="video/mp4" media="(min-width: 768px)">

</head>

<body>

    <!-- Header -->
    @include('components.frontend.header')

    @include('components.frontend.mobile-search')

    <!-- Hero Slider -->
    @include('components.frontend.hero-slider')

    <!-- Best Sellers -->
    <section class="jewellery-products-section pt-30">
        <div class="container">
            <div class="section-heading text-center mb-30">
                <div>
                    <h2 class="mb-0 mt-0">Shop Our Best <span>Sellers</span></h2>
                    <p class="mt-0">Discover customer favourites and top-selling jewellery.</p>
                    <div class="jewellery-products-main-controls">
                        <button type="button" class="jewellery-products-main-prev" aria-label="Previous products">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button type="button" class="jewellery-products-main-next" aria-label="Next products">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="jewellery-products-grid jewellery-products-main-swiper swiper">
                <div class="swiper-wrapper">
                    @forelse ($bestSellerProducts as $product)
                        <x-frontend.product-card :product="$product" card-class="swiper-slide" />
                    @empty
                        <p class="swiper-slide">No products are available right now.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </section>
    {{-- <section class="collection-showcase py-70">
        <div class="collection-showcase-inner">
            <div class="collection-showcase-content">
                <span class="collection-showcase-eyebrow">CUSTOMER FAVOURITES</span>
                <h2>Best<br><span>Sellers</span></h2>
                <p>Explore the jewellery pieces our customers love most.</p>
                <a href="{{ route('customer.shop') }}" class="collection-explore-btn">
                    Explore Best Sellers
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            <div class="collection-showcase-slider">
                <div class="swiper collectionSwiper">
                    <div class="swiper-wrapper">
                        @forelse ($bestSellerProducts as $product)
                            @php
                                $hasDiscount = in_array($product->discount_type, ['percentage', 'fixed'], true)
                                    && $product->sale_price !== null
                                    && (float) $product->sale_price < (float) $product->regular_price;
                                $displayPrice = $hasDiscount ? $product->sale_price : $product->regular_price;
                            @endphp
                            <div class="swiper-slide">
                                <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                    class="collection-slide-card">
                                    <img src="{{ $product->primary_image ? asset('storage/' . $product->primary_image) : asset('frontend/images/category/view-all-categorie.webp') }}"
                                        alt="{{ $product->image_alt_text ?: $product->name }}">
                                    <div class="collection-slide-overlay">
                                        <h3>{{ $product->name }}</h3>
                                        <span>₹{{ number_format((float) $displayPrice, 2) }}</span>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <p>No products are available right now.</p>
                        @endforelse
                    </div>
                </div>

                <div class="collection-slider-controls">
                    <div class="collection-slider-arrows">
                        <button type="button" class="collection-prev" aria-label="Previous collection">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button type="button" class="collection-next" aria-label="Next collection">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                    <div class="collection-pagination"></div>
                </div>
            </div>
        </div>
    </section> --}}

    <div data-deferred-section="categories" data-deferred-url="{{ route('home.section', ['section' => 'categories']) }}" aria-busy="true">
        <div class="home-skeleton-categories" data-deferred-skeleton aria-hidden="true">
            <div class="home-skeleton-category home-skeleton-shimmer"></div>
            <div class="home-skeleton-category home-skeleton-category-content">
                <span class="home-skeleton-line home-skeleton-shimmer"></span>
                <span class="home-skeleton-line home-skeleton-line-short home-skeleton-shimmer"></span>
                <span class="home-skeleton-category-image home-skeleton-shimmer"></span>
            </div>
            <div class="home-skeleton-category home-skeleton-shimmer"></div>
            <div class="home-skeleton-category home-skeleton-shimmer"></div>
        </div>
    </div>

    <!-- Prduct Grid -->
    <section class="jewellery-products-section latest-products-section py-70" data-deferred-section="latest-products" data-deferred-url="{{ route('home.section', ['section' => 'latest-products']) }}" aria-busy="true">
        <div class="container">
            <div class="section-heading text-center mb-30">
                <div>
                    <h2 class="mb-0 mt-0">Shop The Latest <span>Collection</span></h2>
                    <p class="mt-0">Explore our eight newest jewellery arrivals.</p>
                    <div class="jewellery-products-main-controls latest-products-controls">
                        <button type="button" class="jewellery-products-main-prev latest-products-prev" aria-label="Previous latest products">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button type="button" class="jewellery-products-main-next latest-products-next" aria-label="Next latest products">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="jewellery-products-grid jewellery-products-main-swiper latest-products-swiper swiper">
                <div class="home-skeleton-products" data-deferred-skeleton aria-hidden="true">
                    @for ($skeletonIndex = 0; $skeletonIndex < 4; $skeletonIndex++)
                        <div class="home-skeleton-product">
                            <div class="home-skeleton-product-image home-skeleton-shimmer"></div>
                            <span class="home-skeleton-line home-skeleton-shimmer"></span>
                            <span class="home-skeleton-line home-skeleton-line-short home-skeleton-shimmer"></span>
                        </div>
                    @endfor
                </div>
                <div class="swiper-wrapper" data-deferred-target></div>
            </div>
        </div>
    </section>


    @include('components.frontend.shop-reels')

    @include('components.frontend.footer')

    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item is-active" href="{{ route('home') }}" aria-label="Home">
            <span class="material-symbols-outlined" aria-hidden="true">home</span>
            <span>Home</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.wishlist') }}" aria-label="Wishlist" data-store-drawer-open="wishlist" aria-haspopup="dialog" aria-controls="store-drawer">
            <span class="material-symbols-outlined" aria-hidden="true">favorite</span>
            <span>Wishlist</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ auth('web')->check() ? route('customer.account') : route('customer.login') }}" aria-label="My account" @guest('web') data-open-auth @endguest>
            <span class="material-symbols-outlined" aria-hidden="true">person</span>
            <span>My Account</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.cart') }}" aria-label="Cart" data-store-drawer-open="cart" aria-haspopup="dialog" aria-controls="store-drawer">
            <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
            <span>Cart</span>
        </a>
    </nav>

    <script src="{{ asset('frontend/js/header.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}" defer></script>
    {{-- <script src="{{ asset('frontend/js/hero.js') }}?v={{ filemtime(public_path('frontend/js/hero.js')) }}" defer></script> --}}
    <script src="{{ asset('frontend/js/hero.min.js') }}" defer></script>
    {{-- <script src="{{ asset('frontend/js/shoppable-reels.js') }}?v={{ filemtime(public_path('frontend/js/shoppable-reels.js')) }}" defer></script> --}}
    <script src="{{ asset('frontend/js/shoppable-reels.min.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    {{-- <script src="{{ asset('frontend/js/home.js') }}?v={{ filemtime(public_path('frontend/js/home.js')) }}" defer></script> --}}
    <script src="{{ asset('frontend/js/home.min.js') }}" defer></script>
    {{-- <script src="{{ asset('frontend/js/productCard.js') }}?v={{ filemtime(public_path('frontend/js/productCard.js')) }}" defer></script> --}}
    <script src="{{ asset('frontend/js/productCard.min.js') }}" defer></script>
    {{-- <script src="{{ asset('frontend/js/frontend-optimizer.js') }}?v={{ filemtime(public_path('frontend/js/frontend-optimizer.js')) }}" defer></script> --}}
    <script src="{{ asset('frontend/js/frontend-optimizer.js') }}" defer></script>
</body>

</html>
