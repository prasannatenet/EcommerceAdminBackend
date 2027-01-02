<!doctype html>
<html lang="en">

<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription }}">
    @if($product->meta_keywords)<meta name="keywords" content="{{ $product->meta_keywords }}">@endif
    <meta name="robots" content="{{ $product->meta_robots ?: 'index, follow' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="product">
    <meta property="og:url" content="{{ $productUrl }}">
    <meta property="og:title" content="{{ $product->og_title ?: $metaTitle }}">
    <meta property="og:description" content="{{ $product->og_description ?: $metaDescription }}">
    @if($ogImageUrl)<meta property="og:image" content="{{ $ogImageUrl }}">@endif
    <meta name="twitter:card" content="{{ $twitterImageUrl ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $product->twitter_title ?: ($product->og_title ?: $metaTitle) }}">
    <meta name="twitter:description" content="{{ $product->twitter_description ?: ($product->og_description ?: $metaDescription) }}">
    @if($twitterImageUrl)<meta name="twitter:image" content="{{ $twitterImageUrl }}">@endif
    <title>{{ $metaTitle }}</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}?v={{ filemtime(public_path('frontend/css/style.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-cart-icons.css') }}?v={{ filemtime(public_path('frontend/css/mobile-cart-icons.css')) }}">
</head>

<body class="storefront-product pb-60">

    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main class="product-page container">
        <section class="product-layout" aria-label="Product details">
            <div class="product-gallery">
                <div class="product-thumbnails" aria-label="Product photos and videos">
                    @foreach($images as $image)
                        <button class="thumbnail {{ $loop->first ? 'is-active' : '' }}" type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="View product photo {{ $loop->iteration }}"><img src="{{ asset('storage/'.$image) }}" alt="" @if(!$loop->first) loading="lazy" @endif decoding="async" width="80" height="80"></button>
                    @endforeach
                    @foreach($product->videos ?? [] as $video)
                        @if(is_string($video) && $video !== '')
                            <button class="thumbnail thumbnail-video {{ !$images && $loop->first ? 'is-active' : '' }}" type="button" data-video-url="{{ asset('storage/'.$video) }}" aria-pressed="{{ !$images && $loop->first ? 'true' : 'false' }}" aria-label="View product video {{ $loop->iteration }}"><span class="material-symbols-outlined" aria-hidden="true">play_circle</span><span>Video</span></button>
                        @endif
                    @endforeach
                </div>
                <div class="product-photos">
                    <div class="product-image-stage {{ !$images ? 'is-video' : '' }}">
                        @if($images)
                            <img class="product-photo product-photo-primary" src="{{ asset('storage/'.$images[0]) }}" alt="{{ $product->image_alt_text ?: $product->name }}" fetchpriority="high" decoding="async" width="600" height="600">
                        @endif
                        @if($product->videos)
                            <video class="product-video" controls autoplay muted loop playsinline preload="metadata" aria-label="Product video for {{ $product->name }}" @if($images) hidden @else src="{{ asset('storage/'.$product->videos[0]) }}" @endif></video>
                        @endif
                        <div class="product-zoom-lens" aria-hidden="true"></div>
                        <div class="product-zoom" aria-hidden="true"></div>
                    </div>
                </div>
                <div class="product-trust">
                    <div><span class="material-symbols-outlined">verified_user</span>100% Authentic</div>
                    <div><span class="material-symbols-outlined">sell</span>Best Price Guaranteed</div>
                    <div><span class="material-symbols-outlined">local_shipping</span>Quick Shipping</div>
                </div>
            </div>
            <div class="product-info">
                <div class="product-name pb-10">
                    <h2 class="mb-0 mt-0">{{ $product->category ?: 'Jewellery' }}</h2>
                    <h1>{{ $product->name }}</h1>
                    @if($product->short_description)<p>{{ $product->short_description }}</p>@endif
                </div>

                <div class="product-price">
                    <p class="product-price">₹{{ number_format((float) $product->sale_price, 2) }}
                        @if((float) $product->regular_price > (float) $product->sale_price)
                            <del>MRP ₹{{ number_format((float) $product->regular_price, 2) }}</del>
                            <span>Save {{ round((1 - (float) $product->sale_price / (float) $product->regular_price) * 100) }}%</span>
                        @endif
                        @if($isAvailable && $product->manage_stock && $product->stock_quantity <= 5)<span class="fire-alert">Only {{ $product->stock_quantity }} left in stock</span>@endif
                    </p>
                    <div>inclusive of all taxes</div>
                    <div class="stock-status" role="status" aria-label="{{ $isAvailable ? 'In stock' : 'Out of stock' }}">
                        <div class="stock-status__label"><span class="stock-status__dot"
                                aria-hidden="true"></span><strong>{{ $isAvailable ? 'In stock' : 'Out of stock' }}</strong></div>
                    </div>
                </div>

                @php
                    $deliveryMessage = $freeDeliveryThreshold > 0
                        ? ($shippingCharge > 0
                            ? 'Delivery ₹' . number_format($shippingCharge, 2) . '; free on orders of ₹' . number_format($freeDeliveryThreshold, 2) . ' or more'
                            : 'Free delivery on orders of ₹' . number_format($freeDeliveryThreshold, 2) . ' or more')
                        : ($shippingCharge > 0
                            ? 'Delivery charge ₹' . number_format($shippingCharge, 2) . ' at checkout'
                            : 'Free delivery');
                    $milestoneCount = $coupons->count() + 1;
                    $progressTarget = max($freeDeliveryThreshold, (float) $coupons->max('min_order_amount'));
                    $cartProgressPercent = $progressTarget > 0
                        ? min(100, round(($cartSubtotal / $progressTarget) * 100, 1))
                        : 0;
                    $deliveryMilestoneReached = $freeDeliveryThreshold > 0
                        ? $cartSubtotal >= $freeDeliveryThreshold
                        : $shippingCharge <= 0;
                    $deliveryMilestonePosition = $progressTarget > 0 && $freeDeliveryThreshold > 0
                        ? max(8, min(92, round(($freeDeliveryThreshold / $progressTarget) * 100, 1)))
                        : 8;
                @endphp
                <div class="shipping-progress" data-shipping-progress data-cart-subtotal="{{ $cartSubtotal }}" data-progress-target="{{ $progressTarget }}" data-delivery-threshold="{{ $freeDeliveryThreshold }}" data-shipping-charge="{{ $shippingCharge }}" data-delivery-message="{{ $deliveryMessage }}" data-coupon-count="{{ $coupons->count() }}">
                    <div class="shipping-progress__track" data-shipping-progress-track role="progressbar" aria-valuemin="0" aria-valuemax="{{ max(1, $progressTarget) }}" aria-valuenow="{{ min($cartSubtotal, $progressTarget) }}" aria-label="Delivery and {{ $coupons->count() }} available coupon milestones">
                        <span class="shipping-progress__fill" style="width: {{ $cartProgressPercent }}%;"></span>
                        <span class="shipping-progress__milestone shipping-progress__milestone--delivery {{ $deliveryMilestoneReached ? 'is-reached' : '' }}"
                            style="left: {{ $deliveryMilestonePosition }}%;" aria-label="{{ $deliveryMessage }}" data-delivery-milestone><span class="material-symbols-outlined"
                                aria-hidden="true">local_shipping</span></span>
                        @foreach ($coupons as $coupon)
                            @php
                                $couponThreshold = (float) $coupon->min_order_amount;
                                $couponMilestonePosition = $progressTarget > 0 && $couponThreshold > 0
                                    ? max(8, min(92, round(($couponThreshold / $progressTarget) * 100, 1)))
                                    : 8 + (84 * $loop->iteration / $milestoneCount);
                            @endphp
                            <span class="shipping-progress__milestone shipping-progress__milestone--coupon {{ $cartSubtotal >= $couponThreshold ? 'is-reached' : '' }}"
                                style="left: {{ $couponMilestonePosition }}%;"
                                aria-label="Coupon {{ $loop->iteration }}: {{ $coupon->code }}; minimum order ₹{{ number_format($couponThreshold, 2) }}" title="{{ $coupon->code }}">
                                <span class="material-symbols-outlined" aria-hidden="true" data-coupon-threshold="{{ $couponThreshold }}">sell</span>
                            </span>
                        @endforeach
                    </div>
                    <p class="shipping-progress__message" data-shipping-progress-message>
                        {{ $deliveryMessage }}.
                        @if ($progressTarget > 0 && $cartSubtotal < $progressTarget)
                            Cart: ₹{{ number_format($cartSubtotal, 2) }}. Add ₹{{ number_format($progressTarget - $cartSubtotal, 2) }} more to reach the next milestone.
                        @elseif ($progressTarget > 0)
                            All delivery and coupon spending milestones are reached.
                        @else
                            Cart total: ₹{{ number_format($cartSubtotal, 2) }}.
                        @endif
                        @if ($coupons->isNotEmpty())
                            {{ $coupons->count() }} coupon{{ $coupons->count() === 1 ? '' : 's' }} available at checkout.
                        @endif
                    </p>
                </div>

                @if($product->variant_option && $product->variant_value)
                    <div class="product-variants" aria-label="Product options">
                        <p>{{ $product->variant_option }}: {{ $product->variant_value }}</p>
                    </div>
                @endif

                @if($coupons->isNotEmpty())
                <section class="offers-section" aria-labelledby="offers-title">
                    <h2 id="offers-title">Coupons</h2>
                    <div class="coupon-card-grid">
                        @foreach($coupons as $coupon)
                            <article class="coupon-card">
                                <span class="coupon-card__icon material-symbols-outlined" aria-hidden="true">sell</span>
                                <div class="coupon-card__content">
                                    <h3>{{ $coupon->title ?: ucfirst(str_replace('_', ' ', $coupon->type)) }}</h3>
                                    @if($coupon->amount)<p>Save {{ $coupon->type === 'percentage' ? number_format((float) $coupon->amount) . '%' : '₹' . number_format((float) $coupon->amount, 2) }}</p>@endif
                                    <span class="coupon-card__code">Use code <strong>{{ $coupon->code }}</strong></span>
                                    <button class="coupon-card__copy" type="button" data-coupon="{{ $coupon->code }}">Copy</button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
                @endif

                <div class="product-btns">
                    <div class="product-detail__quantity" aria-label="Quantity">
                        <button type="button" aria-label="Decrease quantity"><span class="material-symbols-outlined">
                                remove
                            </span></button><span>1</span><button type="button" aria-label="Increase quantity">
                            <span class="material-symbols-outlined">
                                add
                            </span>
                        </button>
                    </div>
                    <button class="add-to-cart" type="button" aria-label="Add {{ $product->name }} to bag" {{ $isAvailable ? "" : "disabled" }}>
                        <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                        <span class="cart-button-label">ADD TO BAG</span>
                    </button>
                    <button class="buy-now" type="button" {{ $isAvailable ? "" : "disabled" }}>BUY IT NOW</button>
                    <button class="like-btn" type="button" aria-pressed="false">
                        <span class="material-symbols-outlined">
                            favorite
                        </span>
                    </button>
                    <p class="product-action-message" data-product-action-message role="status" aria-live="polite" hidden></p>
                </div>

                <form id="product-cart-form" action="{{ route('customer.cart.add') }}" method="POST" hidden>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="intent" value="">
                </form>
                <form id="product-wishlist-form" action="{{ route('customer.wishlist.add', $product) }}" method="POST" hidden>@csrf</form>

                <div class="payment-trust" aria-label="Payment and delivery assurances">
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/padlock.png') }}" alt=""><span>
                            Secure
                            Payment</span>
                    </div>
                    <div class="divider"></div>
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/credit-card.png') }}" alt="" loading="lazy" decoding="async" width="28" height="28"><span>
                            Multiple Payment
                            Option</span>
                    </div>
                    <div class="divider"></div>
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/security.png') }}" alt="" loading="lazy" decoding="async" width="28" height="28">
                        <span>Data Security</span>
                    </div>
                    <div class="divider"></div>
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/express-delivery.png') }}" alt="" loading="lazy" decoding="async" width="28" height="28"><span>
                            Trusted
                            Delivery Partners</span>
                    </div>
                </div>

                <div class="payment-option">
                    <img style="width: 100%;" src="{{ asset('assets/ui_images/image.png') }}" alt="Payment methods" loading="lazy" decoding="async">
                </div>

                <section class="delivery-options" aria-labelledby="delivery-options-title">
                    <h2 id="delivery-options-title">DELIVERY OPTIONS <span class="material-symbols-outlined"
                            aria-hidden="true">local_shipping</span></h2>
                    <form class="pincode-check" data-pincode-check>
                        <label class="visually-hidden" for="delivery-pincode">Enter pincode</label>
                        <input id="delivery-pincode" name="pincode" type="text" inputmode="numeric"
                            autocomplete="postal-code" placeholder="Enter pincode" pattern="[0-9]{6}" maxlength="6"
                            aria-label="Enter 6-digit pincode">
                        <button type="submit">Check</button>
                    </form>
                    <p class="delivery-options__result" role="status" hidden>Delivery availability is confirmed at checkout.</p>
                </section>

                @if($upsellProducts->isNotEmpty())
                <section class="complete-look" aria-labelledby="complete-look-title">
                    <h2 id="complete-look-title"><span>Complete the Look</span></h2>
                    <div class="look-products" aria-label="Recommended products">
                        @foreach($upsellProducts as $recommendedProduct)
                            <article class="look-product"><a class="look-product__card" href="{{ route('customer.product', $recommendedProduct->publicSlug()) }}">
                                @if($recommendedProduct->primary_image)<img class="look-product__image" src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}" loading="lazy" decoding="async" width="90" height="90">@endif
                                <div class="look-product__details"><h3>{{ $recommendedProduct->name }}</h3><p><strong>₹{{ number_format((float) $recommendedProduct->sale_price, 2) }}</strong>
                                    @if((float) $recommendedProduct->regular_price > (float) $recommendedProduct->sale_price)<del>₹{{ number_format((float) $recommendedProduct->regular_price, 2) }}</del>@endif
                                </p></div>
                            </a></article>
                        @endforeach
                    </div>
                </section>
                @endif

                @if($crossSellProducts->isNotEmpty())
                <section class="frequently-bought" aria-labelledby="frequently-bought-title">
                    <div class="frequently-bought__heading"><h2 id="frequently-bought-title">Frequently Bought Together</h2></div>
                    <div class="frequently-bought__viewport swiper"><div class="frequently-bought__track swiper-wrapper">
                        @foreach($crossSellProducts as $recommendedProduct)
                            <a class="frequently-bought__product swiper-slide" href="{{ route('customer.product', $recommendedProduct->publicSlug()) }}">
                                @if($recommendedProduct->primary_image)<img src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}" loading="lazy" decoding="async" width="220" height="220">@endif
                                <h3>{{ $recommendedProduct->name }}</h3><p><strong>₹{{ number_format((float) $recommendedProduct->sale_price, 2) }}</strong></p>
                            </a>
                        @endforeach
                    </div></div>
                </section>
                @endif

                <div class="product-accordions">
                    <details>
                        <summary>Product details</summary>
                        <div><h2 class="mt-0">{{ $product->name }}</h2><div class="product-description">{!! \App\Support\ProductDescriptionHtml::clean($product->description ?: $product->short_description) !!}</div></div>
                    </details>
                    <details>
                        <summary>Shipping policy</summary>
                        <p>Orders are carefully packed and shipped with tracking. Delivery estimates are shared at
                            checkout.</p>
                    </details>
                    <details>
                        <summary>Return policy</summary>
                        <p>For return and exchange eligibility, please contact our team with your order details.</p>
                    </details>
                </div>

            </div>
        </section>



    </main>

    <!-- REVIEW -->
    <section class="customer-reviews" aria-labelledby="customer-reviews-title">
        <div class="container">

            <div class="customer-reviews__heading">
                <h2 id="customer-reviews-title">Customer Reviews</h2>
            </div>
            <div class="customer-reviews__summary">
                <div class="customer-reviews__score">
                    @if($product->reviews_count)
                        <div class="customer-reviews__rating"><strong>{{ number_format((float) ($product->reviews_avg_rating ?? 0), 1) }}</strong></div>
                        <span>Based on {{ $product->reviews_count }} reviews</span>
                    @else
                        <strong>Review preview</strong>
                        <span>Sample reviews shown until customers share their experiences.</span>
                    @endif
                </div>
            </div>
            <div class="customer-reviews__list" data-reviews-list>
                @if($reviews->isNotEmpty())
                    @include('components.frontend.partials.product-reviews', ['reviews' => $reviews, 'productName' => $product->name])
                @else
                    <article class="customer-review" aria-label="Sample review">
                        <div class="customer-review__buyer">
                            <span class="customer-review__location">Sample review</span>
                            <strong>Priya S.</strong>
                        </div>
                        <div class="customer-review__content">
                            <span class="customer-reviews__stars" aria-label="5 out of 5 stars">★★★★★</span>
                            <h3>Beautiful craftsmanship</h3>
                            <strong class="customer-review__product">{{ $product->name }}</strong>
                            <p>The details look lovely and the finish gives this piece an elegant feel. It would pair beautifully with a festive outfit.</p>
                        </div>
                        @if($images)
                            <div class="customer-review__photos"><img src="{{ asset('storage/'.$images[0]) }}" alt="Product preview of {{ $product->name }}" loading="lazy" decoding="async" width="120" height="120"></div>
                        @endif
                    </article>
                    <article class="customer-review" aria-label="Sample review">
                        <div class="customer-review__buyer">
                            <span class="customer-review__location">Sample review</span>
                            <strong>Ananya R.</strong>
                        </div>
                        <div class="customer-review__content">
                            <span class="customer-reviews__stars" aria-label="5 out of 5 stars">★★★★★</span>
                            <h3>Elegant design</h3>
                            <strong class="customer-review__product">{{ $product->name }}</strong>
                            <p>The design has a graceful look. Its shape and colour would work well for both everyday wear and celebrations.</p>
                        </div>
                        @if($images)
                            <div class="customer-review__photos"><img src="{{ asset('storage/'.($images[1] ?? $images[0])) }}" alt="Product preview of {{ $product->name }}" loading="lazy" decoding="async" width="120" height="120"></div>
                        @endif
                    </article>
                @endif
            </div>
            @if($reviews->hasMorePages())
                <div class="customer-reviews__load-more" style="text-align: center; margin-top: 2rem;">
                    <button type="button" class="shop-all__apply" data-reviews-load-more data-next-url="{{ route('customer.product.reviews', ['product' => $product->id, 'page' => 2]) }}">Load more reviews</button>
                </div>
            @endif
        </div>
    </section>

    <section class="related-products" aria-labelledby="related-products-title">
        <div class="container">
            <div class="related-products__heading">
                <div>
                    <p class="customer-reviews__eyebrow">COMPLETE YOUR LOOK</p>
                    <h2 id="related-products-title">You May Also Like</h2>
                </div>
                <div class="related-products__controls">
                    <button class="related-products__prev" type="button" aria-label="Previous related products"><span
                            class="material-symbols-outlined">chevron_left</span></button>
                    <button class="related-products__next" type="button" aria-label="Next related products"><span
                            class="material-symbols-outlined">chevron_right</span></button>
                </div>
            </div>
            <div class="related-products__viewport swiper"><div class="swiper-wrapper">
                @foreach($relatedProducts as $recommendedProduct)
                    <article class="related-product swiper-slide"><a href="{{ route('customer.product', $recommendedProduct->publicSlug()) }}">
                        @if($recommendedProduct->primary_image)<img src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}" loading="lazy" decoding="async" width="320" height="346">@endif
                        <h3>{{ $recommendedProduct->name }}</h3><p><strong>₹{{ number_format((float) $recommendedProduct->sale_price, 2) }}</strong></p>
                    </a></article>
                @endforeach
            </div></div>
        </div>
    </section>

    @if($recentlyViewedProducts->isNotEmpty())
    <section class="recently-viewed-products mb-30" aria-labelledby="recently-viewed-title">
        <div class="container">
            <h2 id="recently-viewed-title">Recently Viewed</h2>
            <div class="recently-viewed-products__grid">
                @foreach($recentlyViewedProducts as $viewedProduct)
                    <article class="related-product"><a href="{{ route('customer.product', $viewedProduct->publicSlug()) }}">
                        @if($viewedProduct->primary_image)<img src="{{ asset('storage/'.$viewedProduct->primary_image) }}" alt="{{ $viewedProduct->name }}" loading="lazy">@endif
                        <h3>{{ $viewedProduct->name }}</h3><p><strong>₹{{ number_format((float) $viewedProduct->sale_price, 2) }}</strong></p>
                    </a></article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <aside class="sticky-buy-bar" aria-label="Quick add to cart" aria-hidden="true">
        <div class="sticky_header">
            <div class="sticky-buy-bar__product">
                <img class="sticky-buy-bar__image" src="{{ $images ? asset('storage/'.$images[0]) : '' }}" alt="{{ $product->image_alt_text ?: $product->name }}">
            </div>
            <div class="sticky-buy-bar__price">
                <h2 class="sticky-buy-bar__title">{{ $product->name }}</h2>
                <div class="stick_bar_price">
                    <span>Sale price <strong>₹{{ number_format((float) $product->sale_price, 2) }}</strong></span>
                    <span>Regular price <del>₹{{ number_format((float) $product->regular_price, 2) }}</del></span>
                </div>
            </div>
        </div>
        <div class="sticky-buy-bar__actions">
            <div class="sticky-buy-bar__quantity" aria-label="Quantity">
                <button type="button" aria-label="Decrease quantity"><span class="material-symbols-outlined">
                        remove
                    </span></button><span>1</span><button type="button" aria-label="Increase quantity">
                    <span class="material-symbols-outlined">
                        add
                    </span>
                </button>
            </div>
            <button class="sticky-buy-bar__add" type="button" aria-label="Add {{ $product->name }} to bag">
                <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                <span class="cart-button-label">Add to Bag</span>
            </button>
            <button class="sticky-buy-bar__order">Order Now</button>
        </div>
    </aside>

    @include('components.frontend.footer')

    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item" href="{{ route('home') }}" aria-label="Home">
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


    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js" defer></script>
    <script src="{{ asset('frontend/js/header.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/product.min.js') }}?v={{ filemtime(public_path('frontend/js/product.min.js')) }}" defer></script>
    <script src="{{ asset('frontend/js/shipping-progress.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/frontend-optimizer.js') }}?v={{ filemtime(public_path('frontend/js/frontend-optimizer.js')) }}" defer></script>


</body>

</html>

