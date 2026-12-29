<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Standalone Vashu Jewels & Crafts header and footer">
    <title>Vashu Jewels &amp; Crafts | Header &amp; Footer</title>

    <!-- Material Icon and FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined"
        rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css?v=collection-3d-3') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.css') }}">

    <!-- Preload hero videos before the page is displayed -->
    <link rel="preload" href="{{ asset('frontend/images/hero/H2_HPSidekick_Luxury_DT.mp4') }}" as="video"
        type="video/mp4">
    <link rel="preload" href="{{ asset('frontend/images/hero/slide_video_02.mp4') }}" as="video" type="video/mp4">
    <link rel="preload" href="{{ asset('frontend/images/hero/slide_video_03.mp4') }}" as="video" type="video/mp4">
</head>

<body>

    <!-- Header -->
    @include('components.frontend.header')

    @include('components.frontend.mobile-search')

    <!-- Hero Slider -->
    @include('components.frontend.hero-slider')

    <!-- Best Sellers -->
    <section class="jewellery-products-section py-70">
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
                        <div class="jewellery-product-card swiper-slide">
                            <div class="jewellery-product-image-wrap">
                                @php
                                    $productImages = array_values(array_filter(array_merge(
                                        [$product->primary_image],
                                        $product->additional_images ?? [],
                                    ), fn($image) => is_string($image) && $image !== ''));
                                    $hasDiscount = in_array($product->discount_type, ['percentage', 'fixed'], true)
                                        && $product->sale_price !== null
                                        && (float) $product->regular_price > 0
                                        && (float) $product->sale_price < (float) $product->regular_price;
                                    $discountPercentage = $hasDiscount
                                        ? (int) round(((float) $product->regular_price - (float) $product->sale_price) / (float) $product->regular_price * 100)
                                        : 0;
                                @endphp
                                @if ($discountPercentage > 0)
                                    <span class="jewellery-discount-badge">{{ $discountPercentage }}% OFF</span>
                                @endif
                                @if (count($productImages) > 1)
                                    <div class="swiper jewellery-card-swiper">
                                        <div class="swiper-wrapper">
                                            @foreach ($productImages as $image)
                                                <div class="swiper-slide">
                                                    <img src="{{ asset('storage/' . $image) }}"
                                                        alt="{{ $product->image_alt_text ?: $product->name }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="jewellery-card-prev" aria-label="Previous image"><span
                                                class="material-symbols-outlined">chevron_left</span></button>
                                        <button type="button" class="jewellery-card-next" aria-label="Next image"><span
                                                class="material-symbols-outlined">chevron_right</span></button>
                                        <div class="jewellery-card-pagination"></div>
                                    </div>
                                @elseif (count($productImages) === 1)
                                    <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                        class="jewellery-product-image-link">
                                        <img src="{{ asset('storage/' . $productImages[0]) }}"
                                            alt="{{ $product->image_alt_text ?: $product->name }}"
                                            class="jewellery-product-image primary-image">
                                    </a>
                                @else
                                    <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                        class="jewellery-product-image-link">
                                        <div class="jewellery-product-image primary-image" role="img"
                                            aria-label="{{ $product->name }}"></div>
                                    </a>
                                @endif
                            </div>
                            <div class="jewellery-product-info">
                                <div class="jewellery-product-prices">
                                    <strong>₹{{ number_format((float) ($hasDiscount ? $product->sale_price : $product->regular_price), 2) }}</strong>
                                    @if ($hasDiscount)
                                        <del>₹{{ number_format((float) $product->regular_price, 2) }}</del>
                                    @endif
                                </div>
                                <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                    class="jewellery-product-name">{{ $product->name }}</a>
                                <div class="proudcut-info-buttons">
                                    <button type="button" class="jewellery-add-cart">Add to cart</button>
                                    <button type="button" class="like-btn"
                                        aria-label="Add {{ $product->name }} to wishlist"><span
                                            class="material-symbols-outlined">favorite</span></button>
                                </div>
                            </div>
                        </div>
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

    @include('components.frontend.category-showcase')

    <!-- Prduct Grid -->
    <section class="jewellery-products-section latest-products-section py-70">
        <div class="container">
            <div class="section-heading text-center mb-30">
                <div>
                    <h2 class="mb-0 mt-0">Shop The Latest <span>Collection</span></h2>
                    <p class="mt-0">Explore our eight newest jewellery arrivals.</p>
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
                    @forelse ($latestProducts as $product)
                        <div class="jewellery-product-card swiper-slide">
                            <div class="jewellery-product-image-wrap">
                                @php
                                    $productImages = array_values(array_filter(array_merge(
                                        [$product->primary_image],
                                        $product->additional_images ?? [],
                                    ), fn($image) => is_string($image) && $image !== ''));
                                    $hasDiscount = in_array($product->discount_type, ['percentage', 'fixed'], true)
                                        && $product->sale_price !== null
                                        && (float) $product->regular_price > 0
                                        && (float) $product->sale_price < (float) $product->regular_price;
                                    $discountPercentage = $hasDiscount
                                        ? (int) round(((float) $product->regular_price - (float) $product->sale_price) / (float) $product->regular_price * 100)
                                        : 0;
                                @endphp
                                @if ($discountPercentage > 0)
                                    <span class="jewellery-discount-badge">{{ $discountPercentage }}% OFF</span>
                                @endif
                                @if (count($productImages) > 1)
                                    <div class="swiper jewellery-card-swiper">
                                        <div class="swiper-wrapper">
                                            @foreach ($productImages as $image)
                                                <div class="swiper-slide">
                                                    <img src="{{ asset('storage/' . $image) }}"
                                                        alt="{{ $product->image_alt_text ?: $product->name }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="jewellery-card-prev" aria-label="Previous image"><span
                                                class="material-symbols-outlined">chevron_left</span></button>
                                        <button type="button" class="jewellery-card-next" aria-label="Next image"><span
                                                class="material-symbols-outlined">chevron_right</span></button>
                                        <div class="jewellery-card-pagination"></div>
                                    </div>
                                @elseif (count($productImages) === 1)
                                    <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                        class="jewellery-product-image-link">
                                        <img src="{{ asset('storage/' . $productImages[0]) }}"
                                            alt="{{ $product->image_alt_text ?: $product->name }}"
                                            class="jewellery-product-image primary-image">
                                    </a>
                                @else
                                    <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                        class="jewellery-product-image-link">
                                        <div class="jewellery-product-image primary-image" role="img"
                                            aria-label="{{ $product->name }}"></div>
                                    </a>
                                @endif
                            </div>
                            <div class="jewellery-product-info">
                                <div class="jewellery-product-prices">
                                    <strong>₹{{ number_format((float) ($hasDiscount ? $product->sale_price : $product->regular_price), 2) }}</strong>
                                    @if ($hasDiscount)
                                        <del>₹{{ number_format((float) $product->regular_price, 2) }}</del>
                                    @endif
                                </div>
                                <a href="{{ route('customer.product', $product->publicSlug()) }}"
                                    class="jewellery-product-name">{{ $product->name }}</a>
                                <div class="proudcut-info-buttons">
                                    <button type="button" class="jewellery-add-cart">Add to cart</button>
                                    <button type="button" class="like-btn"
                                        aria-label="Add {{ $product->name }} to wishlist"><span
                                            class="material-symbols-outlined">favorite</span></button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="swiper-slide">No products are available right now.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </section>


    @include('components.frontend.footer')

    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item is-active" href="{{ route('home') }}" aria-label="Home">
            <span class="material-symbols-outlined" aria-hidden="true">home</span>
            <span>Home</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.account') }}" aria-label="Wishlist">
            <span class="material-symbols-outlined" aria-hidden="true">favorite</span>
            <span>Wishlist</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.account') }}" aria-label="My account">
            <span class="material-symbols-outlined" aria-hidden="true">person</span>
            <span>My Account</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.cart') }}" aria-label="Cart">
            <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
            <span>Cart</span>
        </a>
    </nav>

    <script src="{{ asset('frontend/js/header.js') }}"></script>
    <script src="{{ asset('frontend/js/mobile-menu.js') }}"></script>
    <script src="{{ asset('frontend/js/search-modal.js') }}"></script>
    <script src="{{ asset('frontend/js/hero.js') }}"></script>
    <script src="{{ asset('frontend/js/shoppable-reels.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('frontend/js/home.js?v=collection-3d-3') }}"></script>
    <script src="{{ asset('frontend/js/productCard.js') }}"></script>
</body>

</html>
