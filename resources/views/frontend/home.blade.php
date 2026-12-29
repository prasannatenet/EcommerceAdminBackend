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
</head>

<body>

    <!-- Header -->
    <header class="main-header">
        <!-- Announcement Bar -->
        <div class="announcement-bar">
            <div class="container">
                <p>Buy 1 Get 1 Free Offer is Live | Limited Time Only</p>
            </div>
        </div>

        <div class="header-scroll-wrap">
        <!-- Main Header -->
        <div class="header-main">
            <div class="container header-main-inner">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="header-logo">
                    <img src="{{ asset('frontend/images/logo.png') }}" alt="">
                </a>
                <!-- Search -->
                <div class="header-search">
                    <span class="material-symbols-outlined">search</span>
                    <input type="search" placeholder="Search our store">
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <a href=') }}"{{ route('customer.shop') }}" class="header-action">
                        <span class="material-symbols-outlined">storefront</span>
                        <small>Stores</small>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="header-action">
                        <span class="material-symbols-outlined">mail</span>
                        <small>Contact Us</small>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="header-action">
                        <span class="material-symbols-outlined">person</span>
                        <small>My Account</small>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="header-action cart-action">
                        <span class="material-symbols-outlined">shopping_bag</span>
                        <small>Cart</small>
                        <span class="cart-count">0</span>
                    </a>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-search-toggle" type="button" aria-label="Open search" aria-haspopup="dialog" aria-controls="mobileSearchModal">
                    <span class="material-symbols-outlined" aria-hidden="true">search</span>
                </button>
                <button class="mobile-menu-toggle" aria-label="Open menu">
                    <span class="material-symbols-outlined">menu</span>
                </button>

            </div>
        </div>

        <!-- Navigation -->
        <div class="header-navigation">
            <div class="container">
                <nav class="navigation-menu">
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Jewellery Sets
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>

                    <div class="nav-item has-mega-menu">

                        <button class="nav-link mega-menu-trigger" aria-expanded="false">
                            Earrings
                            <span class="material-symbols-outlined">keyboard_arrow_down</span>
                        </button>

                        <div class="mega-menu">

                            <div class="container mega-menu-inner">

                                <!-- By Style -->
                                <div class="mega-style-section">

                                    <h4 class="mega-heading">By Style</h4>

                                    <div class="mega-style-grid">

                                        <a href="{{ route('customer.shop') }}" class="mega-style-card">
                                            <div class="mega-style-image">
                                                <img src="{{ asset('frontend/images/mega/earring_Ear Cuff.jpg') }}" alt="Chandbali Earrings">
                                            </div>
                                            <span>Ear Cuff </span>
                                        </a>
                                        <a href=') }}"{{ route('customer.shop') }}" class="mega-style-card">
                                            <div class="mega-style-image">
                                                <img src="{{ asset('frontend/images/mega/earring_Gulmohar Green.jpg') }}" alt="Jhumka Earrings">
                                            </div>
                                            <span>Gulmohar Green</span>
                                        </a>
                                        <a href=') }}"{{ route('customer.shop') }}" class="mega-style-card">
                                            <div class="mega-style-image">
                                                <img src="{{ asset('frontend/images/mega/earring_jumkas.jpg') }}" alt="Hoop Earrings">
                                            </div>
                                            <span>Jumkas</span>
                                        </a>
                                        <a href=') }}"{{ route('customer.shop') }}" class="mega-style-card">
                                            <div class="mega-style-image">
                                                <img src="{{ asset('frontend/images/mega/earring_kundan.jpg') }}" alt="Stud Earrings">
                                            </div>
                                            <span>kundan</span>
                                        </a>
                                        <a href=') }}"{{ route('customer.shop') }}" class="mega-style-card">
                                            <div class="mega-style-image">
                                                <img src="{{ asset('frontend/images/mega/earring_Panchi Kashmiri.jpg') }}"
                                                    alt="Danglers and Drops">
                                            </div>
                                            <span>Panchi Kashmiri</span>
                                        </a>
                                    </div>
                                </div>

                                <!-- By Collection -->
                                <div class="mega-link-section">

                                    <h4 class="mega-heading">By Collection</h4>

                                    <div class="mega-text-links">
                                        <a href=') }}"{{ route('customer.shop') }}">Kundan Earrings</a>
                                        <a href="{{ route('customer.shop') }}">Meenakari Earrings</a>
                                        <a href="{{ route('customer.shop') }}">Oxidised Earrings</a>
                                        <a href="{{ route('customer.shop') }}">Sterling Silver Earrings</a>
                                        <a href="{{ route('customer.shop') }}">Western Earrings</a>
                                        <a href="{{ route('customer.shop') }}">Zircon Earrings</a>
                                    </div>

                                </div>

                                <!-- By Price -->
                                <div class="mega-price-section">

                                    <h4 class="mega-heading">By Price</h4>

                                    <div class="mega-price-links">
                                        <a href="{{ route('customer.shop') }}">Earrings under â‚¹1000</a>
                                        <a href="{{ route('customer.shop') }}">Earrings under â‚¹2000</a>
                                        <a href="{{ route('customer.shop') }}">Earrings under â‚¹3000</a>
                                        <a href="{{ route('customer.shop') }}">Earrings under â‚¹5000</a>
                                    </div>

                                </div>

                                <!-- Featured Collection -->
                                <div class="mega-featured">

                                    <a href="{{ route('customer.shop') }}" class="mega-featured-image">
                                        <img src="{{ asset('frontend/images/mega/earring_trending.jpg') }}" alt="Featured Earrings Collection">
                                        <span class="mega-featured-tag">TRENDING NOW</span>
                                    </a>

                                    <a href=') }}"{{ route('customer.shop') }}" class="mega-featured-button">
                                        Shop All Earrings
                                        <span class="material-symbols-outlined">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Bangles & Bracelets
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Rings
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        The Wedding Edit
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Combos at â‚¹1288
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Men's Jewellery
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Handbags
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-link">
                        Collections
                        <span class="material-symbols-outlined">keyboard_arrow_down</span>
                    </a>
                    <a href="{{ route('customer.shop') }}" class="nav-offer">
                        Buy 2 Get 2 Free
                    </a>
                </nav>
            </div>
        </div>
        </div>
    </header>

    <!-- Mobile Search Popup -->
    <div class="mobile-search-modal" id="mobileSearchModal" aria-hidden="true">
        <section class="mobile-search-dialog" role="dialog" aria-modal="true" aria-labelledby="mobileSearchTitle">
            <header class="mobile-search-dialog-header">
                <h2 id="mobileSearchTitle">Search</h2>
                <button class="mobile-search-close" type="button" aria-label="Close search">
                    <span class="material-symbols-outlined" aria-hidden="true">close</span>
                </button>
            </header>
            <form class="mobile-search-form" role="search">
                <input id="mobileSearchInput" type="search" placeholder="Search necklaces, rings, earrings..." autocomplete="off">
                <button type="submit" aria-label="Search"><span class="material-symbols-outlined" aria-hidden="true">search</span></button>
            </form>
            <section class="mobile-search-trending" aria-labelledby="mobileSearchTrendingTitle">
                <h3 id="mobileSearchTrendingTitle">Most searched</h3>
                <div class="mobile-search-terms">
                    <button type="button">Name Necklace</button>
                    <button type="button">Bangles</button>
                    <button type="button">Earrings</button>
                    <button type="button">Rings</button>
                    <button type="button">Bracelets</button>
                </div>
            </section>
            <section class="mobile-search-featured" aria-labelledby="mobileSearchFeaturedTitle">
                <h3 id="mobileSearchFeaturedTitle">Featured jewellery</h3>
                <div class="mobile-search-products">
                    <a class="mobile-search-product" href="#featured-ring-1">
                        <img src="{{ asset('frontend/images/product_image_01.jpg') }}" alt="Featured jewellery ring">
                        <span class="mobile-search-product-name">Solitaire Ring</span>
                        <span class="mobile-search-product-price">â‚¹8,999</span>
                    </a>
                    <a class="mobile-search-product" href="#featured-ring-2">
                        <img src="{{ asset('frontend/images/product_image_02.jpg') }}" alt="Featured jewellery design">
                        <span class="mobile-search-product-name">Emerald Cut Ring</span>
                        <span class="mobile-search-product-price">â‚¹8,999</span>
                    </a>
                    <a class="mobile-search-product" href="#featured-ring-3">
                        <img src="{{ asset('frontend/images/product_image_03.jpg') }}" alt="Featured jewellery design">
                        <span class="mobile-search-product-name">Classic Gold Ring</span>
                        <span class="mobile-search-product-price">â‚¹6,499</span>
                    </a>
                </div>
            </section>
        </section>
    </div>


    <!-- Hero Slider -->
    <section class="jewellery-hero">
        <div class="hero-slider" id="jewelleryHeroSlider">
            <!-- Slide 01 -->
            <div class="hero-slide active">
                <!-- Left Image -->
                <div class="hero-image-panel">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ asset('frontend/images/hero/mobile_view.jpg">

                        <img src="{{ asset('frontend/images/hero/slide_image_02.webp') }}" alt="Elegant jewellery collection"
                            class="hero-main-image">
                    </picture>
                    <div class="hero-image-content">
                        <span class="hero-eyebrow">THE ART OF ELEGANCE</span>
                        <h1>Elegance That<br>Speaks For You.</h1>
                        <p>Discover jewellery that makes every moment unforgettable.</p>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Explore Collection
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <!-- Right Video -->
                <div class="hero-video-panel">
                    <video class="hero-video" muted loop playsinline preload="metadata"
                        >

                        <source src="{{ asset('frontend/images/hero/H2_HPSidekick_Luxury_DT.mp4') }}" type="video/mp4">
                    </video>
                    <div class="video-overlay"></div>
                    <div class="video-caption">
                        <span>01 / THE COLLECTION</span>
                        <h2>Beauty In Every Detail</h2>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Shop Wedding Edit
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>


            <!-- Slide 02 -->
            <div class="hero-slide">

                <div class="hero-image-panel">

                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ asset('frontend/images/hero/mobile_view.jpg">
                        <img src="{{ asset('frontend/images/hero/slide_image_03.webp') }}" alt="Wedding jewellery collection"
                            class="hero-main-image">
                    </picture>

                    <div class="hero-image-content">
                        <span class="hero-eyebrow">CELEBRATE EVERY MOMENT</span>
                        <h1>Made For Your<br>Special Moments.</h1>
                        <p>Timeless designs for celebrations that matter.</p>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Shop Wedding Edit
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>

                </div>

                <div class="hero-video-panel">
                    <video class="hero-video" muted loop playsinline preload="metadata"
                        >
                        <source src="{{ asset('frontend/images/hero/slide_video_02.mp4" type="video/mp4">
                    </video>

                    <div class="video-overlay"></div>

                    <div class="video-caption">
                        <span>02 / WEDDING EDIT</span>
                        <h2>Designed To Be Remembered</h2>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Shop Wedding Edit
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>

            </div>


            <!-- Slide 03 -->
            <div class="hero-slide">
                <div class="hero-image-panel">
                    <picture>
                        <source media="(max-width: 767px)" srcset="{{ asset('frontend/images/hero/mobile_view.jpg">
                        <img src="{{ asset('frontend/images/hero/slide_image_04.webp') }}" alt="Statement jewellery collection"
                            class="hero-main-image">
                    </picture>
                    <div class="hero-image-content">
                        <span class="hero-eyebrow">A TOUCH OF LUXURY</span>
                        <h1>Make Every Look<br>Unforgettable.</h1>
                        <p>Statement pieces crafted to express your style.</p>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Discover More
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>

                <div class="hero-video-panel">
                    <video class="hero-video" muted loop playsinline preload="metadata"
                        >

                        <source src="{{ asset('frontend/images/hero/slide_video_03.mp4" type="video/mp4">
                    </video>
                    <div class="video-overlay"></div>
                    <div class="video-caption">
                        <span>03 / STATEMENT COLLECTION</span>
                        <h2>Own Your Elegance</h2>
                        <a href=') }}"{{ route('customer.shop') }}" class="hero-shop-btn">
                            Shop Wedding Edit
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>


            <!-- Slider Controls -->
            <div class="hero-slider-controls">
                <div class="hero-pagination">
                    <button class="hero-dot active" data-slide="0" aria-label="Go to slide 1">
                        <span></span>
                    </button>
                    <button class="hero-dot" data-slide="1" aria-label="Go to slide 2">
                        <span></span>
                    </button>
                    <button class="hero-dot" data-slide="2" aria-label="Go to slide 3">
                        <span></span>
                    </button>
                </div>
                <button class="hero-pause-btn" aria-label="Pause slideshow">
                    <span class="material-symbols-outlined">pause</span>
                </button>
            </div>
        </div>
    </section>


    <!-- Video Reels -->
    <section class="shop-reels-section py-70" id="shop-reels">
        <div class="shop-reels-container">
            <div class="section-heading mb-30">
                <div class="text-center">
                    <h2 class="mb-0 mt-0">Shop The <span>Look</span></h2>
                    <p class="mt-0">Discover your favourite jewellery in action.</p>
                </div>
            </div>

            <div class="shop-reels-carousel" id="shop-reels-carousel">
                <div class="shop-reels-arrows">
                    <button class="shop-reels-arrow" id="reels-prev" aria-label="Previous video">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <button class="shop-reels-arrow" id="reels-next" aria-label="Next video">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>
                <div class="shop-reels-track" id="shop-reels-track"></div>
            </div>

            <div class="shop-reels-mobile-hint">
                <span class="material-symbols-outlined">swipe</span>
                Swipe to explore more
            </div>

        </div>
    </section>

    <!-- REEL POPUP -->
    <div class="shop-reels-popup" id="shop-reels-popup">
        <!-- PRODUCT DETAILS BOTTOM SHEET -->
        <div class="reels-product-details-overlay" id="reels-product-details-overlay">
            <div class="reels-product-details-modal">
                <div class="reels-details-drag-handle">
                    <span></span>
                </div>

                <button type="button" class="reels-details-close" id="reels-details-close">
                    <span class="material-symbols-outlined">close</span>
                </button>

                <div class="reels-details-scroll">
                    <div class="reels-details-product-info">
                        <img src="') }}" alt="" id="reels-details-image">
                        <div class="reels-details-product-content">
                            <h3 id="reels-details-title"></h3>

                            <div class="reels-details-price">
                                <strong id="reels-details-price"></strong>
                                <del id="reels-details-old-price"></del>
                                <span id="reels-details-discount"></span>
                            </div>

                        </div>
                    </div>

                    <div class="reels-details-divider"></div>
                    <div class="reels-details-description" id="reels-details-description"></div>
                    <div class="reels-details-specifications">
                        <h3>Product Specification</h3>
                        <div id="reels-details-specifications"></div>
                    </div>

                    <div class="reels-details-highlights">
                        <h3>Key Highlights</h3>
                        <div id="reels-details-highlights"></div>
                    </div>

                    <!-- MOBILE BOTTOM -->
                    <div class="shop-reels-mobile-bottom">
                        <button class="shop-reels-add-cart" id="reels-mobile-cart">
                            ADD TO CART
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </button>

                    </div>

                </div>
            </div>
        </div>




        <button class="shop-reels-popup-close" id="reels-popup-close" aria-label="Close">
            <span class="material-symbols-outlined">close</span>
        </button>

        <div class="shop-reels-arrow-wrapper">
            <!-- Popup Previous Button -->
            <button type="button" class="shop-reels-popup-prev" id="reels-popup-prev">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>

            <!-- Popup Next Button -->
            <button type="button" class="shop-reels-popup-next" id="reels-popup-next">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </div>
        <div class="shop-reels-popup-content">
            <div class="shop-reels-popup-video">
                <video id="reels-popup-video" playsinline loop></video>

                <!-- MOBILE HEADER -->
                <div class="shop-reels-mobile-top">
                    <span class="shop-reels-brand">VASUH <b>JEWELS</b></span>
                    <button id="reels-mute" aria-label="Mute video">
                        <span class="material-symbols-outlined">volume_off</span>
                    </button>
                </div>

                <!-- MOBILE PRODUCT DETAILS -->
                <div class="shop-reels-mobile-product">
                    <div class="shop-reels-product-thumb">
                        <span class="material-symbols-outlined">diamond</span>
                    </div>

                    <div class="shop-reels-mobile-product-info">
                        <h3 id="reels-mobile-title"></h3>
                        <div class="shop-reels-price">
                            <strong id="reels-mobile-price"></strong>
                            <del id="reels-mobile-old-price"></del>
                            <span id="reels-mobile-discount"></span>
                        </div>
                    </div>
                </div>

                <!-- MOBILE ACTIONS -->
                <div class="shop-reels-mobile-actions">
                    <button id="reels-mobile-wishlist" aria-label="Add to wishlist">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                    <button id="reels-mobile-like" aria-label="Like video">
                        <span class="material-symbols-outlined">thumb_up</span>
                    </button>
                </div>

                <!-- MOBILE BOTTOM -->
                <div class="shop-reels-mobile-bottom">
                    <button class="shop-reels-add-cart" id="reels-mobile-cart">
                        ADD TO CART
                        <span class="material-symbols-outlined">shopping_bag</span>
                    </button>

                    <button class="shop-reels-more" id="reels-more">
                        <span class="material-symbols-outlined">more_horiz</span>
                    </button>

                    <div class="shop-reels-more-menu" id="reels-more-menu">
                        <button data-action="bag">
                            <span class="material-symbols-outlined">shopping_bag</span>
                            View Bag
                        </button>
                        <button data-action="share">
                            <span class="material-symbols-outlined">share</span>
                            Share Product
                        </button>
                        <button data-action="product">
                            <span class="material-symbols-outlined">open_in_new</span>
                            View Product
                        </button>
                    </div>
                </div>

                <!-- PLAYBACK PROGRESS -->
                <div class="shop-reels-progress">
                    <div class="shop-reels-progress-fill" id="reels-progress-fill"></div>
                </div>
            </div>

            <!-- DESKTOP PRODUCT DETAILS -->

            <div class="shop-reels-popup-details">

                <!-- Product Images Gallery -->
                <div class="shop-reels-popup-gallery" id="reels-popup-gallery">
                    <!-- Images JavaScript se automatically load hongi -->
                </div>

                <h2 id="reels-popup-title"></h2>

                <div class="shop-reels-popup-price">
                    <strong id="reels-popup-price"></strong>
                    <del id="reels-popup-old-price"></del>
                    <span id="reels-popup-discount"></span>
                </div>

                <p class="shop-reels-popup-description">
                    Add a touch of elegance to your style with this beautiful
                    jewellery piece from Vasuh Jewels.
                </p>

                <div class="shop-reels-popup-buttons">
                    <button class="shop-reels-add-cart" id="reels-desktop-cart">
                        ADD TO CART
                    </button>
                    <button class="shop-reels-buy-now">BUY IT NOW</button>

                    <button class="shop-reels-wishlist" id="reels-desktop-wishlist">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                </div>

                <div class="shop-reels-popup-extra">
                    <span>
                        <span class="material-symbols-outlined">verified</span>
                        Quality Jewellery
                    </span>
                    <span>
                        <span class="material-symbols-outlined">local_shipping</span>
                        Shop Online
                    </span>
                </div>

            </div>


        </div>
    </div>

    <!-- TOAST -->
    <div class="shop-reels-toast" id="shop-reels-toast"></div>

    <!-- Catgegory Collection -->
    <section class="collection-showcase py-70">
        <div class="collection-showcase-inner">
            <!-- LEFT CONTENT -->
            <div class="collection-showcase-content">
                <h2>Our<br>Collections</h2>
                <p>
                    Discover thoughtfully curated jewellery collections
                    designed to celebrate your individuality and timeless style.
                </p>
                <a href="{{ route('customer.shop') }}" class="collection-explore-btn">
                    Explore Collections
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>

            <!-- RIGHT SLIDER -->
            <div class="collection-showcase-slider">
                <div class="swiper collectionSwiper">
                    <div class="swiper-wrapper">
                        <!-- SLIDE 1 -->
                        <div class="swiper-slide">
                            <a href="{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_01.webp') }}" alt="My Embrace Collection">
                                <div class="collection-slide-overlay">
                                    <h3>MY EMBRACE</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>

                        <!-- SLIDE 2 -->
                        <div class="swiper-slide">
                            <a href=') }}"{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_02.webp') }}" alt="Essence Collection">
                                <div class="collection-slide-overlay">
                                    <h3>ESSENCE</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>

                        <!-- SLIDE 3 -->
                        <div class="swiper-slide">
                            <a href=') }}"{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_03.webp') }}" alt="Everyday Elegance Collection">
                                <div class="collection-slide-overlay">
                                    <h3>EVERYDAY ELEGANCE</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>

                        <!-- SLIDE 4 -->
                        <div class="swiper-slide">
                            <a href=') }}"{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_04.webp') }}" alt="Royal Heritage Collection">
                                <div class="collection-slide-overlay">
                                    <h3>ROYAL HERITAGE</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>

                        <!-- SLIDE 5 -->
                        <div class="swiper-slide">
                            <a href=') }}"{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_05.webp') }}" alt="Timeless Beauty Collection">
                                <div class="collection-slide-overlay">
                                    <h3>TIMELESS BEAUTY</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>

                        <!-- SLIDE 6 -->
                        <div class="swiper-slide">
                            <a href=') }}"{{ route('customer.shop') }}" class="collection-slide-card">
                                <img src="{{ asset('frontend/images/collection/slide_05.webp') }}" alt="Timeless Beauty Collection">
                                <div class="collection-slide-overlay">
                                    <h3>TIMELESS BEAUTY</h3>
                                    <span>Explore Collection</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- SLIDER CONTROLS -->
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
    </section>

    <!-- Home Category -->
    <section class="jewellery-category-section">
        <div class="jewellery-category-container jewellery-category-swiper swiper">
            <div class="swiper-wrapper">
            <!-- TOP LEFT LARGE CATEGORY -->
            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-category-card category-large swiper-slide">
                <img src="{{ asset('frontend/images/category/earrings.webp') }}" alt="Shop Earrings">
                <div class="jewellery-category-overlay"></div>
                <span class="jewellery-category-btn">
                    SHOP EARRINGS
                </span>
            </a>


            <!-- TOP RIGHT CATEGORY WITH HEADING -->
            <div class="jewellery-category-right swiper-slide">
                <div class="jewellery-category-heading">
                    <span>EXPLORE OUR HANDPICKED COLLECTIONS</span>
                    <h2>Shop By Category</h2>
                </div>

                <a href=') }}"{{ route('customer.shop') }}" class="jewellery-category-card category-large">
                    <img src="{{ asset('frontend/images/category/necklaces.webp') }}" alt="Shop Necklaces">
                    <div class="jewellery-category-overlay"></div>
                    <span class="jewellery-category-btn">
                        SHOP NECKLACES
                    </span>
                </a>
            </div>


            <!-- BOTTOM CATEGORY 1 -->
            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-category-card category-small swiper-slide">
                <img src="{{ asset('frontend/images/category/bracelets.webp') }}" alt="Shop Bracelets">
                <div class="jewellery-category-overlay"></div>
                <span class="jewellery-category-btn">
                    SHOP BRACELETS
                </span>
            </a>


            <!-- BOTTOM CATEGORY 2 -->
            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-category-card category-small swiper-slide">
                <img src="{{ asset('frontend/images/category/rings.webp') }}" alt="Shop Rings">
                <div class="jewellery-category-overlay"></div>
                <span class="jewellery-category-btn">
                    SHOP RINGS
                </span>
            </a>

            <!-- BOTTOM PROMOTIONAL BANNER -->
            <a href="/categories" class="jewellery-category-card category-small category-view-all swiper-slide">
                <img src="{{ asset('frontend/images/category/view-all-categorie.webp') }}" alt="Explore all jewellery categories">
                <div class="jewellery-category-overlay"></div>
                <div class="jewellery-category-banner-content">
                    <span class="category-banner-eyebrow">
                        FIND YOUR PERFECT STYLE
                    </span>
                    <h3>
                        Something<br>
                        Beautiful
                        Awaits You.
                    </h3>
                    <span class="category-view-all-btn">
                        VIEW ALL CATEGORIES
                        <span class="material-symbols-outlined">
                            arrow_forward
                        </span>
                    </span>
                </div>
            </a>
            </div>
            <div class="jewellery-category-pagination"></div>
        </div>
    </section>

    <!-- Prduct Grid -->
    <section class="jewellery-products-section py-70">
        <div class="container">
            <div class="section-heading text-center mb-30">
                <div>
                    <h2 class="mb-0 mt-0">Shop The Trending <span>Collection</span></h2>
                    <p class="mt-0">Discover your favourite jewellery in action.</p>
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
                    <!-- PRODUCT CARD 1 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">78% OFF</span>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-1.webp"
                                    alt="Peora Geometric Gold Plated Modern Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-1.webp') }}" alt="Peora Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹819</strong>
                                <del>â‚¹3,745</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Peora Geometric Gold Plated Modern Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 2 - SWIPER GALLERY -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">45% OFF</span>
                            <div class="swiper jewellery-card-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-2.webp') }}" alt="Gold Kundan Earrings">
                                    </div>

                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Gold Kundan Earrings Side View">
                                    </div>

                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Gold Kundan Earrings Detail">
                                    </div>
                                </div>
                                <button type="button" class="jewellery-card-prev">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </button>
                                <button type="button" class="jewellery-card-next">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </button>
                                <div class="jewellery-card-pagination"></div>
                            </div>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹1,250</strong>
                                <del>â‚¹2,299</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Elegant Gold Plated Kundan Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 3 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">50% OFF</span>
                            <a href="{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Traditional Pearl Drop Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Pearl Drop Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹999</strong>
                                <del>â‚¹1,999</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Traditional Pearl Drop Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 4 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">30% OFF</span>
                            <a href="{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Designer Gold Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Designer Gold Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹1,399</strong>
                                <del>â‚¹1,999</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Designer Gold Plated Statement Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>

                        </div>
                    </div>
                    <!-- PRODUCT CARD 1 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">78% OFF</span>
                            <a href="{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-1.webp"
                                    alt="Peora Geometric Gold Plated Modern Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-1.webp') }}" alt="Peora Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹819</strong>
                                <del>â‚¹3,745</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Peora Geometric Gold Plated Modern Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 2 - SWIPER GALLERY -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">45% OFF</span>
                            <div class="swiper jewellery-card-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-2.webp') }}" alt="Gold Kundan Earrings">
                                    </div>

                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Gold Kundan Earrings Side View">
                                    </div>

                                    <div class="swiper-slide">
                                        <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Gold Kundan Earrings Detail">
                                    </div>
                                </div>
                                <button type="button" class="jewellery-card-prev">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </button>
                                <button type="button" class="jewellery-card-next">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </button>
                                <div class="jewellery-card-pagination"></div>
                            </div>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹1,250</strong>
                                <del>â‚¹2,299</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Elegant Gold Plated Kundan Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 3 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">50% OFF</span>
                            <a href="{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Traditional Pearl Drop Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-3.webp') }}" alt="Pearl Drop Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹999</strong>
                                <del>â‚¹1,999</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Traditional Pearl Drop Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCT CARD 4 - HOVER IMAGE -->
                    <div class="jewellery-product-card swiper-slide">
                        <div class="jewellery-product-image-wrap">
                            <span class="jewellery-discount-badge">30% OFF</span>
                            <a href="{{ route('customer.shop') }}" class="jewellery-product-image-link">
                                <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Designer Gold Earrings"
                                    class="jewellery-product-image primary-image">
                                <img src="{{ asset('frontend/images/products/earring-4.webp') }}" alt="Designer Gold Earrings Alternate View"
                                    class="jewellery-product-image secondary-image">
                            </a>
                        </div>

                        <div class="jewellery-product-info">
                            <div class="jewellery-product-prices">
                                <strong>â‚¹1,399</strong>
                                <del>â‚¹1,999</del>
                            </div>
                            <a href=') }}"{{ route('customer.shop') }}" class="jewellery-product-name">
                                Designer Gold Plated Statement Earrings
                            </a>
                            <div class="proudcut-info-buttons">
                                <button type="button" class="jewellery-add-cart">
                                    Add to cart
                                </button>
                                <button class="like-btn">
                                    <span class="material-symbols-outlined">
                                        favorite
                                    </span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Footer -->
    <section class="footer-wrapper">
        <footer>
            <div class="footer-main">
                <div class="footer-column footer-brand">
                    <h2>Address</h2>
                    <address>
                        Store No. 8,<br>
                        Hawa Sarak Civil Lines Bais Godam,<br>
                        Jaipur, Rajasthan 302018, India
                    </address>
                    <a href="tel:+919587777677">9587777677</a>
                    <a href="mailto:vasuhJewelscrafts@gmail.com">vasuhJewelscrafts@gmail.com</a>

                    <div class="newsletter-form">
                        <input type="email" name="contact[email]" class="newsletter-input" value=""
                            placeholder="Your Email Address" required="" aria-label="Email address">
                        <button type="submit" class="newsletter-btn" aria-label="Subscribe">
                            Subscribe
                        </button>
                    </div>
                </div>

                <nav class="footer-column" aria-label="Quick links">
                    <h2>Quick Links</h2>
                    <a href="{{ route('home') }}">Quality Jewellery</a>
                    <a href="{{ route('customer.cart') }}">Easy Checkout</a>
                    <a href="mailto:vasuhJewelscrafts@gmail.com">Contact Us</a>
                </nav>

                <nav class="footer-column" aria-label="Shopping links">
                    <h2>Quick Links</h2>
                    <a href="{{ route('customer.account') }}">Order Tracking</a>
                    <a href="{{ route('customer.account') }}">Wishlist</a>
                    <a href="{{ route('home') }}">Secure Shopping</a>
                </nav>

                <nav class="footer-column" aria-label="Categories">
                    <h2>Categories</h2>
                    <a href="{{ route('customer.shop') }}">Bangles</a>
                    <a href="{{ route('customer.shop') }}">Bracelet</a>
                    <a href="{{ route('customer.shop') }}">Earrings</a>
                    <a href="{{ route('customer.shop') }}">Necklace</a>
                    <a href="{{ route('customer.shop') }}">Pendent</a>
                </nav>

                <nav class="footer-column" aria-label="Information">
                    <h2>Information</h2>
                    <a href="https://vasuhjewels.com/terms-of-use">Terms of Use</a>
                    <a href="https://vasuhjewels.com/cookies-policy">Cookies Policy</a>
                    <a href="https://vasuhjewels.com/privacy-policy">Privacy Policy</a>
                    <a href="https://vasuhjewels.com/shipping-returns">Shipping &amp; Return Policies</a>
                </nav>
            </div>

            <div class="copy-right text-center">
                &copy; 2026, VasuhJewels. All Rights Reserved.
            </div>

            <div class="footer-tag-line">
                <span> <img src="{{ asset('frontend/images/v-logo-icon.png') }}" alt=""></span>
                <div class="text">Vasuh Jewels</div>
                <span><img src="{{ asset('frontend/images/v-logo-icon.png') }}" alt=""></span>
            </div>
        </footer>
    </section>




    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item is-active" href=') }}"{{ route('home') }}" aria-label="Home">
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




