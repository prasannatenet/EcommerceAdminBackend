<!-- Video Reels -->
    <script>window.shopReelsProducts = {{ Js::from($reelProducts ?? []) }};</script>
    <section class="shop-reels-section py-70" id="shop-reels" @if (!isset($reelProducts)) data-deferred-section="reels" data-deferred-url="{{ route('home.section', ['section' => 'reels']) }}" aria-busy="true" @elseif ($reelProducts->isEmpty()) hidden @endif>
        <div class="shop-reels-container">
            <div class="section-heading mb-30">
                <div class="text-center">
                    <h2 class="mb-0 mt-0">Shop The <span>Look</span></h2>
                    <p class="mt-0">Discover your favourite jewellery in action.</p>
                </div>
            </div>

            <div class="shop-reels-carousel" id="shop-reels-carousel">
                @if (! isset($reelProducts))
                    <div class="home-skeleton-reels" data-deferred-skeleton aria-hidden="true">
                        <div class="home-skeleton-reel home-skeleton-reel-side home-skeleton-shimmer"></div>
                        <div class="home-skeleton-reel home-skeleton-shimmer"></div>
                        <div class="home-skeleton-reel home-skeleton-reel-side home-skeleton-shimmer"></div>
                    </div>
                @endif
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
                        <img src="" alt="" id="reels-details-image">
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
                        <button class="shop-reels-add-cart" id="reels-mobile-cart" aria-label="Add to cart">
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
                    <button class="shop-reels-add-cart" id="reels-mobile-cart" aria-label="Add to cart">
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

                <p class="shop-reels-popup-description" id="reels-popup-description"></p>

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
