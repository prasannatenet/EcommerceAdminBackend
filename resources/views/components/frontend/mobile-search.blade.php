<div class="mobile-search-modal" id="mobileSearchModal" aria-hidden="true">
    <section class="mobile-search-dialog" role="dialog" aria-modal="true" aria-labelledby="mobileSearchTitle">
        <header class="mobile-search-dialog-header">
            <h2 id="mobileSearchTitle">Search</h2>
            <button class="mobile-search-close" type="button" aria-label="Close search">
                <span class="material-symbols-outlined" aria-hidden="true">close</span>
            </button>
        </header>
        <form class="mobile-search-form" role="search" method="GET" action="{{ route('customer.shop') }}">
            <input id="mobileSearchInput" name="search" type="search" value="{{ request()->routeIs('customer.shop') ? request('search') : '' }}" maxlength="100" placeholder="Search necklaces, rings, earrings..." autocomplete="off">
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
                    <span class="mobile-search-product-price">₹8,999</span>
                </a>
                <a class="mobile-search-product" href="#featured-ring-2">
                    <img src="{{ asset('frontend/images/product_image_02.jpg') }}" alt="Featured jewellery design">
                    <span class="mobile-search-product-name">Emerald Cut Ring</span>
                    <span class="mobile-search-product-price">₹8,999</span>
                </a>
                <a class="mobile-search-product" href="#featured-ring-3">
                    <img src="{{ asset('frontend/images/product_image_03.jpg') }}" alt="Featured jewellery design">
                    <span class="mobile-search-product-name">Classic Gold Ring</span>
                    <span class="mobile-search-product-price">₹6,499</span>
                </a>
            </div>
        </section>
    </section>
</div>
