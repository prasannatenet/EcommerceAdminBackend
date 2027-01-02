(function () {
    function initVasuhProductCards(root = document) {
        if (!root || typeof Swiper === "undefined") {
            return;
        }

        const mainProductsSwipers = root.querySelectorAll(
            ".jewellery-products-main-swiper"
        );

        mainProductsSwipers.forEach(function (swiperElement) {
            if (swiperElement.dataset.vasuhInitialized === "true") {
                return;
            }
            const section = swiperElement.closest(
                ".jewellery-products-section"
            );

            if (!section) return;

            swiperElement.dataset.vasuhInitialized = "true";

            const nextButton = section.querySelector(
                ".jewellery-products-main-next"
            );

            const prevButton = section.querySelector(
                ".jewellery-products-main-prev"
            );

            new Swiper(swiperElement, {
                slidesPerView: 2,
                spaceBetween: 16,
                speed: 500,
                grabCursor: true,
                watchOverflow: true,
                nested: true,
                navigation: {
                    nextEl: nextButton,
                    prevEl: prevButton
                },
                breakpoints: {
                    360: { slidesPerView: 2, spaceBetween: 16 },
                    393: { slidesPerView: 2, spaceBetween: 16 },
                    480: { slidesPerView: 2, spaceBetween: 16 },
                    701: { slidesPerView: 3, spaceBetween: 20 },
                    1101: { slidesPerView: 4, spaceBetween: 24 }
                }
            });
        });

        /* =====================================
           PRODUCT CARD SWIPER
        ===================================== */

        const productSwipers = root.querySelectorAll(
            ".jewellery-card-swiper"
        );

        productSwipers.forEach(function (swiperElement) {
            if (swiperElement.dataset.vasuhInitialized === "true") {
                return;
            }

            const card = swiperElement.closest(
                ".jewellery-product-card"
            );

            if (!card) return;

            swiperElement.dataset.vasuhInitialized = "true";

            const nextButton = card.querySelector(
                ".jewellery-card-next"
            );

            const prevButton = card.querySelector(
                ".jewellery-card-prev"
            );

            const pagination = card.querySelector(
                ".jewellery-card-pagination"
            );

            new Swiper(swiperElement, {
                slidesPerView: 1,
                spaceBetween: 0,
                loop: true,
                speed: 500,
                grabCursor: true,
                watchOverflow: true,
                navigation: {
                    nextEl: nextButton,
                    prevEl: prevButton
                },
                pagination: {
                    el: pagination,
                    clickable: true
                }
            });
        });

        /* =====================================
           ADD TO CART BUTTON
        ===================================== */

        const addToCartButtons = root.querySelectorAll(
            ".jewellery-add-cart"
        );

        addToCartButtons.forEach(function (button) {
            if (button.dataset.vasuhInitialized === "true") {
                return;
            }
            button.dataset.vasuhInitialized = "true";

            button.addEventListener("click", function () {
                const productCard = button.closest(
                    ".jewellery-product-card"
                );

                if (!productCard) return;

                const productName = productCard.querySelector(
                    ".jewellery-product-name"
                )?.textContent.trim() || "";

                const productPrice = productCard.querySelector(
                    ".jewellery-product-prices strong"
                )?.textContent.trim() || "";

                const productImage = productCard.querySelector(
                    ".jewellery-product-image, .swiper-slide img"
                )?.src || "";

                const product = {
                    id: productCard.dataset.productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: 1
                };

                document.dispatchEvent(
                    new CustomEvent("vasuh:add-to-cart", {
                        detail: product
                    })
                );
            });
        });
    }

    window.initVasuhProductCards = initVasuhProductCards;

    document.addEventListener("DOMContentLoaded", function () {
        initVasuhProductCards(document);
    });
})();
