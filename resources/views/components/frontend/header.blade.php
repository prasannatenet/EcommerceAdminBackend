<header class="main-header">
    <div class="announcement-bar">
        <div class="container"><p>Buy 1 Get 1 Free Offer is Live | Limited Time Only</p></div>
    </div>
    <div class="header-scroll-wrap">
        <div class="header-main">
            <div class="container header-main-inner">
                <a href="{{ route('home') }}" class="header-logo" aria-label="Vasuh Jewels home"><img src="{{ asset('frontend/images/logo.png') }}" alt="Vasuh Jewels"  decoding="async"></a>
                <form class="header-search" role="search" method="GET" action="{{ route('customer.shop') }}"><button type="submit" aria-label="Search products"><span class="material-symbols-outlined" aria-hidden="true">search</span></button><input type="search" name="search" value="{{ request()->routeIs('customer.shop') ? request('search') : '' }}" maxlength="100" placeholder="Search our store" aria-label="Search our store"></form>
                <div class="header-actions">
                    <a href="{{ route('customer.wishlist') }}" class="header-action" data-store-drawer-open="wishlist" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined">favorite</span><small>Wishlist</small><span class="header-drawer-count" data-drawer-count="wishlist" hidden>0</span></a>
                    <a href="{{ route('customer.shop') }}" class="header-action"><span class="material-symbols-outlined">mail</span><small>Contact Us</small></a>
                    @auth('web')
                        <a href="{{ route('customer.account') }}" class="header-action"><span class="material-symbols-outlined">person</span><small>My Account</small></a>
                    @else
                        <a href="{{ route('customer.login') }}" class="header-action" data-open-auth><span class="material-symbols-outlined">person</span><small>Login / Signup</small></a>
                    @endauth
                    <a href="{{ route('customer.cart') }}" class="header-action cart-action" data-store-drawer-open="cart" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined">shopping_bag</span><small>Cart</small><span class="cart-count" data-drawer-count="cart">0</span></a>
                </div>
                <button class="mobile-search-toggle" type="button" aria-label="Open search" aria-haspopup="dialog" aria-controls="mobileSearchModal"><span class="material-symbols-outlined" aria-hidden="true">search</span></button>
                <button class="mobile-menu-toggle" type="button" aria-label="Open menu" aria-haspopup="dialog" aria-controls="mobile-menu-dialog"><span class="material-symbols-outlined" aria-hidden="true">menu</span></button>
            </div>
        </div>
        <div class="header-navigation">
            <div class="container"><nav class="navigation-menu" aria-label="Main navigation">
                <a href="{{ route('customer.shop') }}" @class(['nav-link', 'nav-offer' => request()->routeIs('customer.shop', 'customer.category')]) @if (request()->routeIs('customer.shop', 'customer.category')) aria-current="page" @endif>Shop All</a>
                <div class="nav-item has-mega-menu">
                    <button class="nav-link mega-menu-trigger" type="button" aria-expanded="false">Earrings <span class="material-symbols-outlined">keyboard_arrow_down</span></button>
                    <div class="mega-menu"><div class="container mega-menu-inner">
                        <div class="mega-style-section"><h4 class="mega-heading">By Style</h4><div class="mega-style-grid">
                            @foreach ([['earring_Ear Cuff.jpg', 'Ear Cuff'], ['earring_Gulmohar Green.jpg', 'Gulmohar Green'], ['earring_jumkas.jpg', 'Jumkas'], ['earring_kundan.jpg', 'Kundan'], ['earring_Panchi Kashmiri.jpg', 'Panchi Kashmiri']] as [$image, $label])
                                <a href="{{ route('customer.shop') }}" class="mega-style-card"><div class="mega-style-image"><img src="{{ asset('frontend/images/mega/' . $image) }}" alt="{{ $label }}" loading="lazy" decoding="async"></div><span>{{ $label }}</span></a>
                            @endforeach
                        </div></div>
                        <div class="mega-link-section"><h4 class="mega-heading">By Collection</h4><div class="mega-text-links">
                            @foreach (['Kundan Earrings', 'Meenakari Earrings', 'Oxidised Earrings', 'Sterling Silver Earrings', 'Western Earrings', 'Zircon Earrings'] as $label)<a href="{{ route('customer.shop') }}">{{ $label }}</a>@endforeach
                        </div></div>
                        <div class="mega-price-section"><h4 class="mega-heading">By Price</h4><div class="mega-price-links">
                            @foreach ([1000, 2000, 3000, 5000] as $price)<a href="{{ route('customer.shop') }}">Earrings under ₹{{ $price }}</a>@endforeach
                        </div></div>
                        <div class="mega-featured"><a href="{{ route('customer.shop') }}" class="mega-featured-image"><img src="{{ asset('frontend/images/mega/earring_trending.jpg') }}" alt="Featured Earrings Collection" loading="lazy" decoding="async"><span class="mega-featured-tag">TRENDING NOW</span></a><a href="{{ route('customer.shop') }}" class="mega-featured-button">Shop All Earrings <span class="material-symbols-outlined">arrow_forward</span></a></div>
                    </div></div>
                </div>
                @foreach (['Bangles & Bracelets', 'Rings', 'The Wedding Edit', 'Combos at ₹1288', "Men's Jewellery", 'Handbags', 'Collections'] as $label)
                    <a href="{{ route('customer.shop') }}" class="nav-link">{{ $label }}@if (in_array($label, ['Bangles & Bracelets', 'Rings', "Men's Jewellery", 'Handbags', 'Collections'])) <span class="material-symbols-outlined">keyboard_arrow_down</span>@endif</a>
                @endforeach
                <a href="{{ route('customer.shop') }}" class="nav-offer">Buy 2 Get 2 Free</a>
            </nav></div>
        </div>
    </div>
</header>

<template id="mobile-menu-template">
    <main class="mobile-menu-shell">
        <header class="mobile-menu-header">
            <a class="mobile-menu-logo" href="{{ route('home') }}" aria-label="Vasuh Jewels home"><img src="{{ asset('frontend/images/logo.png') }}" alt="Vasuh Jewels" width="150" height="75" decoding="async"></a>
            <div class="mobile-menu-actions">
                <a href="{{ route('customer.wishlist') }}" aria-label="Wishlist" data-store-drawer-open="wishlist" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined">favorite</span></a>
                <a href="{{ route('customer.cart') }}" aria-label="Shopping bag" data-store-drawer-open="cart" aria-haspopup="dialog" aria-controls="store-drawer"><span class="material-symbols-outlined">shopping_bag</span></a>
                <button class="mobile-menu-close" type="button" aria-label="Close menu"><span class="material-symbols-outlined">close</span></button>
            </div>
        </header>
        <nav class="mobile-navigation" aria-label="Mobile navigation">
            <details class="mobile-nav-group" open><summary>Jewellery Sets</summary><div class="mobile-nav-submenu">
                @foreach (['Rings', 'Earrings', 'Necklace', 'Bracelet'] as $label)<a href="{{ route('customer.shop', ['search' => $label]) }}">{{ $label }}</a>@endforeach
            </div></details>
            <div class="mobile-header-navigation-slot" aria-live="polite"></div>
        </nav>
        <footer class="mobile-menu-footer">
            @auth('web')
                <a class="mobile-login-link" href="{{ route('customer.account') }}"><span class="material-symbols-outlined" aria-hidden="true">person</span><span>My Account</span><span class="material-symbols-outlined mobile-login-arrow" aria-hidden="true">arrow_forward</span></a>
            @else
                <a class="mobile-login-link" href="{{ route('customer.login') }}" data-open-auth><span class="material-symbols-outlined" aria-hidden="true">person</span><span>Sign up / Login</span><span class="material-symbols-outlined mobile-login-arrow" aria-hidden="true">arrow_forward</span></a>
            @endauth
        </footer>
    </main>
</template>

<div class="store-drawer-backdrop" data-store-drawer data-drawer-data-url="{{ route('api.customer.drawer-data') }}" data-cart-add-url="{{ route('customer.cart.add') }}" data-wishlist-add-url-template="{{ url('/wishlist/__PRODUCT_ID__') }}" data-cart-url="{{ route('customer.cart') }}" data-checkout-url="{{ route('customer.checkout.show') }}" data-authenticated="{{ auth('web')->check() ? 'true' : 'false' }}" data-wishlist-url="{{ route('customer.wishlist') }}" aria-hidden="true">
    <section class="store-drawer" id="store-drawer" role="dialog" aria-modal="true" aria-labelledby="store-drawer-title" tabindex="-1">
        <header class="store-drawer__header">
            <div><p class="store-drawer__eyebrow">VASUH JEWELS</p><h2 id="store-drawer-title" data-store-drawer-title>Cart</h2></div>
            <button class="store-drawer__close" type="button" data-store-drawer-close aria-label="Close drawer"><span class="material-symbols-outlined" aria-hidden="true">close</span></button>
        </header>
        <div class="store-drawer__content" data-store-drawer-content aria-live="polite"><p class="store-drawer__loading">Loading your items…</p></div>
        <footer class="store-drawer__footer" data-store-drawer-footer hidden></footer>
    </section>
</div>

@once
    <link rel="stylesheet" href="{{ asset('frontend/css/store-drawers.min.css') }}">
    <script src="{{ asset('frontend/js/store-drawers.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/store-actions.min.js') }}" defer></script>
@endonce

@include('components.frontend.auth-modal')
