@props([
    'product',
    'cardClass' => '',
])

@php
    $productImages = array_values(array_filter(array_merge(
        [$product->primary_image],
        $product->additional_images ?? [],
    ), fn ($image) => is_string($image) && $image !== ''));
    $hasDiscount = in_array($product->discount_type, ['percentage', 'fixed'], true)
        && $product->sale_price !== null
        && (float) $product->regular_price > 0
        && (float) $product->sale_price < (float) $product->regular_price;
    $discountPercentage = $hasDiscount
        ? (int) round(((float) $product->regular_price - (float) $product->sale_price) / (float) $product->regular_price * 100)
        : 0;
    $productUrl = route('customer.product', $product->publicSlug());
    $isOutOfStock = $product->manage_stock && $product->stock_quantity < 1;
@endphp

<article class="{{ trim('jewellery-product-card ' . $cardClass) }}" data-product-id="{{ $product->id }}" data-add-cart-url="{{ route('customer.cart.add') }}" data-add-wishlist-url="{{ route('customer.wishlist.add', $product) }}">
    <div class="jewellery-product-image-wrap">
        @if ($discountPercentage > 0)
            <span class="jewellery-discount-badge">{{ $discountPercentage }}% OFF</span>
        @endif
        @if (count($productImages) > 1)
            <div class="swiper jewellery-card-swiper">
                <div class="swiper-wrapper">
                    @foreach ($productImages as $image)
                        <div class="swiper-slide">
                            <a href="{{ $productUrl }}">
                                <img src="{{ asset('storage/' . $image) }}" loading="lazy" decoding="async" width="400" height="432" alt="{{ $product->image_alt_text ?: $product->name }}">
                            </a>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="jewellery-card-prev" aria-label="Previous image"><span class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>
                <button type="button" class="jewellery-card-next" aria-label="Next image"><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>
                <div class="jewellery-card-pagination"></div>
            </div>
        @elseif (count($productImages) === 1)
            <a href="{{ $productUrl }}" class="jewellery-product-image-link">
                <img src="{{ asset('storage/' . $productImages[0]) }}" loading="lazy" decoding="async" width="400" height="432" alt="{{ $product->image_alt_text ?: $product->name }}" class="jewellery-product-image primary-image">
            </a>
        @else
            <a href="{{ $productUrl }}" class="jewellery-product-image-link">
                <div class="jewellery-product-image primary-image" role="img" aria-label="{{ $product->name }}"></div>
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
        <a href="{{ $productUrl }}" class="jewellery-product-name">{{ $product->name }}</a>
        <div class="proudcut-info-buttons">
            <button type="button" class="jewellery-add-cart" data-add-cart-trigger aria-label="{{ $isOutOfStock ? 'Out of stock' : 'Add '.$product->name.' to cart' }}" @disabled($isOutOfStock)>
                <span class="cart-button-label">{{ $isOutOfStock ? 'Out of stock' : 'Add to cart' }}</span>
                @unless ($isOutOfStock)<span class="cart-button-icon material-symbols-outlined" aria-hidden="true">shopping_bag</span>@endunless
            </button>
            <button type="button" class="like-btn" data-add-wishlist-trigger aria-pressed="false" aria-label="Add {{ $product->name }} to wishlist"><span class="material-symbols-outlined" aria-hidden="true">favorite</span></button>
        </div>
    </div>
</article>
