<header class="main-header">
    <div class="announcement-bar">
        <div class="container"><p>Buy 1 Get 1 Free Offer is Live | Limited Time Only</p></div>
    </div>
    <div class="header-scroll-wrap">
        <div class="header-main">
            <div class="container header-main-inner">
                <a href="{{ route('home') }}" class="header-logo" aria-label="Vasuh Jewels home"><img src="{{ asset('frontend/images/logo.png') }}" alt="Vasuh Jewels"></a>
                <div class="header-search"><span class="material-symbols-outlined">search</span><input type="search" placeholder="Search our store" aria-label="Search our store"></div>
                <div class="header-actions">
                    <a href="{{ route('customer.shop') }}" class="header-action"><span class="material-symbols-outlined">storefront</span><small>Stores</small></a>
                    <a href="{{ route('customer.shop') }}" class="header-action"><span class="material-symbols-outlined">mail</span><small>Contact Us</small></a>
                    <a href="{{ route('customer.account') }}" class="header-action"><span class="material-symbols-outlined">person</span><small>My Account</small></a>
                    <a href="{{ route('customer.cart') }}" class="header-action cart-action"><span class="material-symbols-outlined">shopping_bag</span><small>Cart</small><span class="cart-count">0</span></a>
                </div>
                <button class="mobile-search-toggle" type="button" aria-label="Open search" aria-haspopup="dialog" aria-controls="mobileSearchModal"><span class="material-symbols-outlined" aria-hidden="true">search</span></button>
                <button class="mobile-menu-toggle" type="button" aria-label="Open menu"><span class="material-symbols-outlined" aria-hidden="true">menu</span></button>
            </div>
        </div>
        <div class="header-navigation">
            <div class="container"><nav class="navigation-menu" aria-label="Main navigation">
                <a href="{{ route('customer.shop') }}" class="nav-link">Jewellery Sets <span class="material-symbols-outlined">keyboard_arrow_down</span></a>
                <div class="nav-item has-mega-menu">
                    <button class="nav-link mega-menu-trigger" type="button" aria-expanded="false">Earrings <span class="material-symbols-outlined">keyboard_arrow_down</span></button>
                    <div class="mega-menu"><div class="container mega-menu-inner">
                        <div class="mega-style-section"><h4 class="mega-heading">By Style</h4><div class="mega-style-grid">
                            @foreach ([['earring_Ear Cuff.jpg', 'Ear Cuff'], ['earring_Gulmohar Green.jpg', 'Gulmohar Green'], ['earring_jumkas.jpg', 'Jumkas'], ['earring_kundan.jpg', 'Kundan'], ['earring_Panchi Kashmiri.jpg', 'Panchi Kashmiri']] as [$image, $label])
                                <a href="{{ route('customer.shop') }}" class="mega-style-card"><div class="mega-style-image"><img src="{{ asset('frontend/images/mega/' . $image) }}" alt="{{ $label }}"></div><span>{{ $label }}</span></a>
                            @endforeach
                        </div></div>
                        <div class="mega-link-section"><h4 class="mega-heading">By Collection</h4><div class="mega-text-links">
                            @foreach (['Kundan Earrings', 'Meenakari Earrings', 'Oxidised Earrings', 'Sterling Silver Earrings', 'Western Earrings', 'Zircon Earrings'] as $label)<a href="{{ route('customer.shop') }}">{{ $label }}</a>@endforeach
                        </div></div>
                        <div class="mega-price-section"><h4 class="mega-heading">By Price</h4><div class="mega-price-links">
                            @foreach ([1000, 2000, 3000, 5000] as $price)<a href="{{ route('customer.shop') }}">Earrings under ₹{{ $price }}</a>@endforeach
                        </div></div>
                        <div class="mega-featured"><a href="{{ route('customer.shop') }}" class="mega-featured-image"><img src="{{ asset('frontend/images/mega/earring_trending.jpg') }}" alt="Featured Earrings Collection"><span class="mega-featured-tag">TRENDING NOW</span></a><a href="{{ route('customer.shop') }}" class="mega-featured-button">Shop All Earrings <span class="material-symbols-outlined">arrow_forward</span></a></div>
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
            <a class="mobile-menu-logo" href="{{ route('home') }}" aria-label="Vasuh Jewels home"><img src="{{ asset('frontend/images/logo.png') }}" alt="Vasuh Jewels"></a>
            <div class="mobile-menu-actions">
                <a href="{{ route('customer.wishlist') }}" aria-label="Wishlist"><span class="material-symbols-outlined">favorite</span></a>
                <a href="{{ route('customer.cart') }}" aria-label="Shopping bag"><span class="material-symbols-outlined">shopping_bag</span></a>
                <button class="mobile-menu-close" type="button" aria-label="Close menu"><span class="material-symbols-outlined">close</span></button>
            </div>
        </header>
        <nav class="mobile-navigation" aria-label="Mobile navigation">
            <details class="mobile-nav-group" open><summary>Jewellery Sets</summary><div class="mobile-nav-submenu">
                @foreach (['Rings', 'Earrings', 'Necklace', 'Bracelet', 'Jewellery Sets'] as $label)<a href="{{ route('customer.shop') }}">{{ $label }}</a>@endforeach
            </div></details>
            <div class="mobile-header-navigation-slot" aria-live="polite"></div>
        </nav>
        <footer class="mobile-menu-footer"><a class="mobile-login-link" href="{{ route('customer.login') }}"><span class="material-symbols-outlined" aria-hidden="true">person</span><span>Sign up / Login</span><span class="material-symbols-outlined mobile-login-arrow" aria-hidden="true">arrow_forward</span></a></footer>
    </main>
</template>
