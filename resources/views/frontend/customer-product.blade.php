<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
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
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/customer-product.css') }}">
</head>

<body class="storefront-product">

    <main class="product-page container">
        <section class="product-layout" aria-label="Product details">
            <div class="product-gallery">
                <div class="product-thumbnails" aria-label="More product photos">
                    @foreach($images as $image)
                        <button class="thumbnail {{ $loop->first ? 'is-active' : '' }}" type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="View product photo {{ $loop->iteration }}"><img src="{{ asset('storage/'.$image) }}" alt=""></button>
                    @endforeach
                </div>
                <div class="product-photos">
                    <div class="product-image-stage">
                        @if($images)
                            <img class="product-photo product-photo-primary" src="{{ asset('storage/'.$images[0]) }}" alt="{{ $product->image_alt_text ?: $product->name }}">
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

                @if($coupons->isNotEmpty())
                <div class="shipping-progress">
                    <div class="shipping-progress__track" aria-label="Free delivery and coupon milestones">
                        <span class="shipping-progress__fill" style="width: 40%;"></span>
                        <span class="shipping-progress__milestone shipping-progress__milestone--delivery"
                            aria-label="Free delivery"><span class="material-symbols-outlined"
                                aria-hidden="true">local_shipping</span></span>
                        <span class="shipping-progress__milestone shipping-progress__milestone--coupon-one"
                            aria-label="First coupon"><span class="material-symbols-outlined"
                                aria-hidden="true">verified</span></span>
                        <span class="shipping-progress__milestone shipping-progress__milestone--coupon-two"
                            aria-label="Second coupon"><span class="material-symbols-outlined"
                                aria-hidden="true">verified</span></span>
                    </div>
                    <p class="shipping-progress__message">Available coupons at checkout</p>
                </div>
                @endif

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
                                    <h3>{{ ucfirst(str_replace('_', ' ', $coupon->type)) }}</h3>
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
                    <button class="add-to-cart" type="button" {{ $isAvailable ? "" : "disabled" }}>
                        <span class="material-symbols-outlined">shopping_bag</span>
                        ADD TO BAG
                    </button>
                    <button class="buy-now" type="button" {{ $isAvailable ? "" : "disabled" }}>BUY IT NOW</button>
                    <button class="like-btn" type="button">
                        <span class="material-symbols-outlined">
                            favorite
                        </span>
                    </button>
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
                        <img src="{{ asset('assets/ui_images/credit-card.png') }}" alt=""><span>
                            Multiple Payment
                            Option</span>
                    </div>
                    <div class="divider"></div>
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/security.png') }}" alt="">
                        <span>Data Security</span>
                    </div>
                    <div class="divider"></div>
                    <div class="payment-trust__item">
                        <img src="{{ asset('assets/ui_images/express-delivery.png') }}" alt=""><span>
                            Trusted
                            Delivery Partners</span>
                    </div>
                </div>

                <div class="payment-option">
                    <img style="width: 100%;" src="{{ asset('assets/ui_images/image.png') }}" alt="Payment methods">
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
                                @if($recommendedProduct->primary_image)<img class="look-product__image" src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}">@endif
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
                                @if($recommendedProduct->primary_image)<img src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}">@endif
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
            <div class="customer-reviews__list">
                @forelse($reviews as $review)
                    <article class="customer-review"><div class="customer-review__buyer"><strong>{{ $review->user?->name ?? 'Customer' }}</strong></div>
                        <div class="customer-review__content"><span class="customer-reviews__stars" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', (int) $review->rating) }}</span><strong class="customer-review__product">{{ $product->name }}</strong><p>{{ $review->review }}</p></div>
                    </article>
                @empty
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
                            <div class="customer-review__photos"><img src="{{ asset('storage/'.$images[0]) }}" alt="Product preview of {{ $product->name }}"></div>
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
                            <div class="customer-review__photos"><img src="{{ asset('storage/'.($images[1] ?? $images[0])) }}" alt="Product preview of {{ $product->name }}"></div>
                        @endif
                    </article>
                @endforelse
            </div>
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
                        @if($recommendedProduct->primary_image)<img src="{{ asset('storage/'.$recommendedProduct->primary_image) }}" alt="{{ $recommendedProduct->name }}">@endif
                        <h3>{{ $recommendedProduct->name }}</h3><p><strong>₹{{ number_format((float) $recommendedProduct->sale_price, 2) }}</strong></p>
                    </a></article>
                @endforeach
            </div></div>
        </div>
    </section>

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
            <button class="sticky-buy-bar__add" type="button">
                <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                <span>Add to Bag</span>
            </button>
            <button class="sticky-buy-bar__order">Order Now</button>
        </div>
    </aside>


    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="{{ asset('frontend/js/customer-product.js') }}"></script>


</body>

</html>

