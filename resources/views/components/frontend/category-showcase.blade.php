<section class="jewellery-category-section">
    <div class="jewellery-category-mobile-heading">
        <span>EXPLORE OUR HANDPICKED COLLECTIONS</span>
        <h2>Shop By Category</h2>
    </div>
    <div class="jewellery-category-container jewellery-category-swiper swiper" role="region" aria-label="Shop by category" tabindex="0">
        <div class="swiper-wrapper">
            @foreach ($categories as $index => $category)
                @php
                    $categoryKey = strtolower($category->slug ?: $category->name);
                    $fallbackImage = match (true) {
                        str_contains($categoryKey, 'earring') => 'earrings.webp',
                        str_contains($categoryKey, 'necklace'), str_contains($categoryKey, 'pendant') => 'necklaces.webp',
                        str_contains($categoryKey, 'bracelet'), str_contains($categoryKey, 'bangle') => 'bracelets.webp',
                        str_contains($categoryKey, 'ring') => 'rings.webp',
                        default => 'view-all-categorie.webp',
                    };
                    $imageUrl = $category->image
                        ? Storage::disk('public')->url($category->image)
                        : asset('frontend/images/category/' . $fallbackImage);
                @endphp

                @if ($index === 1)
                    <div class="jewellery-category-right swiper-slide">
                        <div class="jewellery-category-heading">
                            <span>EXPLORE OUR HANDPICKED COLLECTIONS</span>
                            <h2>Shop By Category</h2>
                        </div>
                        <a href="{{ route('customer.category', ['category' => $category->slug ?: $category->id]) }}" class="jewellery-category-card category-large">
                            <img src="{{ $imageUrl }}" alt="Shop {{ $category->name }}" loading="lazy" decoding="async" width="400" height="480">
                            <div class="jewellery-category-overlay"></div>
                            <span class="jewellery-category-btn">SHOP {{ strtoupper($category->name) }}</span>
                        </a>
                    </div>
                @else
                    <a href="{{ route('customer.category', ['category' => $category->slug ?: $category->id]) }}" class="jewellery-category-card {{ $index === 0 ? 'category-large' : 'category-small' }} swiper-slide">
                        <img src="{{ $imageUrl }}" alt="Shop {{ $category->name }}" loading="lazy" decoding="async">
                        <div class="jewellery-category-overlay"></div>
                        <span class="jewellery-category-btn">SHOP {{ strtoupper($category->name) }}</span>
                    </a>
                @endif
            @endforeach

            <a href="{{ route('customer.categories') }}" class="jewellery-category-card category-small category-view-all swiper-slide">
                <img src="{{ asset('frontend/images/category/view-all-categorie.webp') }}" alt="Explore all jewellery categories" loading="lazy" decoding="async">
                <div class="jewellery-category-overlay"></div>
                <div class="category-banner-content jewellery-category-banner-content">
                    <span class="category-banner-eyebrow">FIND YOUR PERFECT STYLE</span>
                    <h3>Something<br>Beautiful Awaits You.</h3>
                    <span class="category-view-all-btn">VIEW ALL CATEGORIES <span class="material-symbols-outlined">arrow_forward</span></span>
                </div>
            </a>
        </div>
        <div class="jewellery-category-pagination" aria-label="Category slides"></div>
    </div>
</section>
