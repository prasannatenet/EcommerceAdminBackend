document.addEventListener("DOMContentLoaded", () => {

    /* =========================================
       PRODUCT / VIDEO DATA
       Add new products here when needed.
    ========================================= */

    const reelsProducts = [
        {
            id: 1,
            title: "Parrot Pendant",
            price: 1657.50,
            oldPrice: 1950,
            video: "https://vasuhjewels.com/storage/products/videos/aYfVOTjbeJlSCLD08H0fiji4HxAnuFuiNP0eClDj.mov",
            productUrl: "",
            images: [
                "images/mega/earring_Ear Cuff.jpg",
                "images/mega/earring_Ear Cuff.jpg",
                "images/mega/earring_Ear Cuff.jpg"
            ],
            description: "Add your product description here.",

            specifications: [
                "Material: Skin Friendly | Hypoallergenic",
                "Craftsmanship: Ethically Handmade",
                "Waterproof: Retains Colour and Brilliance"
            ],

            highlights: [
                "Premium Materials: Add product highlight here.",
                "Perfect for Layering: Add product highlight here."
            ]

        },
        {
            id: 2,
            title: "Pachi Kundan Earcuff with Jhumka",
            price: 2150,
            oldPrice: null,
            video: "https://vasuhjewels.com/storage/products/videos/BvF0pUhDRLv260gIcrBenLm5lUUPrIasc6KushML.mov",
            productUrl: "",
            images: [
                "images/mega/earring_jumkas.jpg",
                "images/mega/earring_jumkas.jpg",
                "images/mega/earring_jumkas.jpg"
            ],
            description: "Add your product description here.",

            specifications: [
                "Material: Skin Friendly | Hypoallergenic",
                "Craftsmanship: Ethically Handmade",
                "Waterproof: Retains Colour and Brilliance"
            ],

            highlights: [
                "Premium Materials: Add product highlight here.",
                "Perfect for Layering: Add product highlight here."
            ]
        },
        {
            id: 3,
            title: "Panchi Kashmiri Earrings-016",
            price: 1550,
            oldPrice: null,
            video: "https://vasuhjewels.com/storage/products/videos/Cjf7m5mMVGC917xdPHrA1Y02PuX1O1CQ4fBzEuVB.mov",
            productUrl: "",
            images: [
                "images/mega/earring_kundan.jpg",
                "images/mega/earring_kundan.jpg",
                "images/mega/earring_kundan.jpg"
            ],
            description: "Add your product description here.",

            specifications: [
                "Material: Skin Friendly | Hypoallergenic",
                "Craftsmanship: Ethically Handmade",
                "Waterproof: Retains Colour and Brilliance"
            ],

            highlights: [
                "Premium Materials: Add product highlight here.",
                "Perfect for Layering: Add product highlight here."
            ]
        }
    ];



    /* =====================================
   PRODUCT DETAILS MODAL (Mobile only)
===================================== */

const detailsOverlay = document.getElementById(
    "reels-product-details-overlay"
);

const detailsClose = document.getElementById(
    "reels-details-close"
);

const mobileProductTitle = document.getElementById(
    "reels-mobile-title"
);

function openProductDetails() {

    if (!currentProduct || !detailsOverlay) return;

    const product = currentProduct;
    const productDiscount = discount(product);

    document.getElementById("reels-details-image").src =
        product.images?.[0] || "";

    document.getElementById("reels-details-image").alt =
        product.title;

    document.getElementById("reels-details-title").textContent =
        product.title;

    document.getElementById("reels-details-price").textContent =
        money(product.price);

    const oldPrice = document.getElementById(
        "reels-details-old-price"
    );

    oldPrice.textContent = product.oldPrice
        ? money(product.oldPrice)
        : "";

    oldPrice.style.display =
        product.oldPrice ? "inline" : "none";

    const discountLabel = document.getElementById(
        "reels-details-discount"
    );

    discountLabel.textContent = productDiscount
        ? productDiscount + "% OFF"
        : "";

    discountLabel.style.display =
        productDiscount ? "inline" : "none";

    document.getElementById(
        "reels-details-description"
    ).textContent = product.description || "";

    const specifications = document.getElementById(
        "reels-details-specifications"
    );

    specifications.innerHTML = "";

    (product.specifications || []).forEach(item => {

        const p = document.createElement("p");
        p.textContent = item;

        specifications.appendChild(p);

    });

    const highlights = document.getElementById(
        "reels-details-highlights"
    );

    highlights.innerHTML = "";

    const list = document.createElement("ol");

    (product.highlights || []).forEach(item => {

        const li = document.createElement("li");
        li.textContent = item;

        list.appendChild(li);

    });

    highlights.appendChild(list);

    // Open animation
    detailsOverlay.classList.add("active");

}


function closeProductDetails() {

    if (!detailsOverlay) return;

    // Close animation
    detailsOverlay.classList.remove("active");

}

if (mobileProductTitle) {
    mobileProductTitle.style.cursor = "pointer";
    mobileProductTitle.addEventListener("click", openProductDetails);
}
if (detailsClose) {
    detailsClose.addEventListener("click", closeProductDetails);
}

if (detailsOverlay) {
    detailsOverlay.addEventListener("click", event => {
        if (event.target === detailsOverlay) {
            closeProductDetails();
        }
    });
}



    /* =========================================
       ELEMENTS
    ========================================= */

    const track = document.getElementById("shop-reels-track");
    const carousel = document.getElementById("shop-reels-carousel");

    const popup = document.getElementById("shop-reels-popup");
    const popupVideo = document.getElementById("reels-popup-video");

    const popupTitle = document.getElementById("reels-popup-title");
    const popupPrice = document.getElementById("reels-popup-price");
    const popupOldPrice = document.getElementById("reels-popup-old-price");
    const popupDiscount = document.getElementById("reels-popup-discount");

    const mobileTitle = document.getElementById("reels-mobile-title");
    const mobilePrice = document.getElementById("reels-mobile-price");
    const mobileOldPrice = document.getElementById("reels-mobile-old-price");
    const mobileDiscount = document.getElementById("reels-mobile-discount");
    const mobileProductThumb = document.querySelector(".shop-reels-product-thumb");

    const progressFill = document.getElementById("reels-progress-fill");
    const toast = document.getElementById("shop-reels-toast");

    if (!track || !carousel || !popup || !popupVideo) {
        console.warn("Shoppable reels: Required HTML elements are missing.");
        return;
    }

    /* =========================================
       STATE
    ========================================= */

    let activeIndex = 0;
    let currentProduct = null;
    let toastTimer = null;
    let isMuted = true;
    let isMobile = window.matchMedia("(max-width: 650px)").matches;
    let isAnimating = false;
    let resizeTimer = null;
    let hasAutoAdvanced = false;

    const ANIMATION_DURATION = 720;

    /* =========================================
       HELPERS
    ========================================= */

    const money = value => {
        return "₹" + Number(value).toLocaleString("en-IN", {
            minimumFractionDigits: value % 1 ? 2 : 0,
            maximumFractionDigits: 2
        });
    };

    const discount = product => {
        if (!product.oldPrice || product.oldPrice <= product.price) {
            return null;
        }

        return Math.round(
            ((product.oldPrice - product.price) / product.oldPrice) * 100
        );
    };

    const showToast = message => {
        if (!toast) return;

        toast.textContent = message;
        toast.classList.add("show");

        clearTimeout(toastTimer);

        toastTimer = setTimeout(() => {
            toast.classList.remove("show");
        }, 2500);
    };

    function getProduct(index) {
        const safeIndex =
            (index % reelsProducts.length + reelsProducts.length) %
            reelsProducts.length;

        return reelsProducts[safeIndex];
    }

    function updateMobileProductThumb(product) {
        if (!mobileProductThumb) return;

        const firstImage = product.images && product.images[0];
        mobileProductThumb.replaceChildren();

        if (firstImage) {
            const image = document.createElement("img");
            image.src = firstImage;
            image.alt = product.title;
            mobileProductThumb.appendChild(image);
        }
    }

    /* =========================================
       DESKTOP CARD POSITIONING

       Card width: 30rem
       Card height: 50rem

       Center: 100%
       Adjacent: 82%
       Outer: 68%

       Position spacing:
       Adjacent: 28.8rem
       Outer: 52.8rem
    ========================================= */

    function getOffsetX(offset) {
        const distance = Math.abs(offset);
        if (distance === 0) return 0;
        if (distance === 1) return 28.8;
        if (distance === 2) return 52.8;
        return 52.8 + ((distance - 2) * 24);
    }

    function setCardPosition(card, offset, animate = true) {
        const distance = Math.abs(offset);
        const scale =
            distance === 0 ? 1 :
                distance === 1 ? 0.82 :
                    distance === 2 ? 0.68 : 0.55;

        const x = offset === 0
            ? 0
            : Math.sign(offset) * getOffsetX(offset);

        card.dataset.offset = String(offset);
        card.style.setProperty("--reel-scale", scale);
        card.style.setProperty("--reel-x", `${x}rem`);
        card.style.setProperty("--reel-z", String(10 - distance));
        card.style.setProperty(
            "--reel-opacity",
            distance > 2 ? "0" : "1"
        );
        card.classList.toggle("is-center", offset === 0);
        card.classList.toggle("is-adjacent-left", offset === -1);
        card.classList.toggle("is-adjacent-right", offset === 1);
        card.classList.toggle("is-outer-left", offset === -2);
        card.classList.toggle("is-outer-right", offset === 2);

        card.style.pointerEvents = distance > 2 ? "none" : "auto";

        if (!animate) {
            card.style.transition = "none";
            card.offsetHeight;
            card.style.removeProperty("transition");
        }
    }

    /* =========================================
       CREATE DESKTOP CARD
    ========================================= */

    function createCard(product, offset) {
        const card = document.createElement("div");
        card.className = "shop-reels-card";
        card.dataset.productId = String(product.id);

        // Video
        const video = document.createElement("video");

        video.src = product.video;
        video.playsInline = true;
        video.muted = true;
        video.loop = true;
        video.preload = offset === 0 ? "auto" : "metadata";

        // Play Icon
        const playIcon = document.createElement("div");

        playIcon.className = "shop-reels-card-play";

        playIcon.innerHTML = `
        <span class="material-symbols-outlined">play_arrow</span>
    `;

        // Product Info
        const info = document.createElement("div");
        info.className = "shop-reels-card-info";
        const title = document.createElement("h3");
        title.textContent = product.title;
        const price = document.createElement("span");
        price.textContent = money(product.price);
        info.append(title, price);

        // Product Images Gallery
        const imagesWrapper = document.createElement("div");
        imagesWrapper.className = "shop-reels-card-images";
        (product.images || []).forEach((image, index) => {
            const img = document.createElement("img");
            img.src = image;
            img.alt = `${product.title} - Image ${index + 1}`;
            img.loading = "lazy";
            img.className = "shop-reels-product-image";
            imagesWrapper.appendChild(img);

        });

        card.append(video, playIcon, info, imagesWrapper);
        card.addEventListener("click", () => {
            if (isAnimating) return;
            const cardOffset = Number(card.dataset.offset);

            if (cardOffset !== 0) {
                moveCarousel(cardOffset);
                return;
            }
            openPopup(product);
        });
        setCardPosition(card, offset, false);
        return card;
    }

    /* =========================================
       CENTER VIDEO PLAY / OTHER VIDEOS PAUSE
    ========================================= */

    function playCenterVideo() {
        track.querySelectorAll(".shop-reels-card video").forEach(video => {
            const card = video.closest(".shop-reels-card");
            if (card?.dataset.offset === "0") {
                video.play().catch(() => { });
            } else {
                video.pause();
            }
        });
    }

    /* =========================================
       INITIAL DESKTOP CAROUSEL
    ========================================= */

    function renderDesktopCarousel() {
        track.innerHTML = "";
        for (let offset = -2; offset <= 2; offset++) {
            const product = getProduct(activeIndex + offset);
            const card = createCard(product, offset);
            track.appendChild(card);
        }
        playCenterVideo();
    }
    /* =========================================
   INFINITE ANIMATED DESKTOP SLIDE

   Next:
   All cards slide left.
   New card enters from right.

   Previous:
   All cards slide right.
   New card enters from left.
========================================= */

    function moveCarousel(direction) {
        if (
            isAnimating ||
            popup.classList.contains("active") ||
            isMobile ||
            reelsProducts.length === 0
        ) {
            return;
        }

        // Side card click: move by the clicked card's offset.
        const step = direction > 0 ? 1 : -1;
        if (Math.abs(direction) > 1) {
            const steps = Math.min(Math.abs(direction), 2);
            for (let i = 0; i < steps; i++) {
                setTimeout(() => {
                    moveCarousel(step);
                }, i * (ANIMATION_DURATION + 50));
            }
            return;
        }

        isAnimating = true;

        const existingCards = [
            ...track.querySelectorAll(".shop-reels-card")
        ];

        // Pause preview videos during animation.
        existingCards.forEach(card => {
            const video = card.querySelector("video");
            if (video) video.pause();
        });

        if (direction === 1) {

            // New card right side se enter karega.
            const incomingProduct = getProduct(activeIndex + 3);
            const incomingCard = createCard(incomingProduct, 3);
            track.appendChild(incomingCard);

            // Existing cards left side move hongi.
            existingCards.forEach(card => {
                const oldOffset = Number(card.dataset.offset);
                setCardPosition(card, oldOffset - 1);
            });

            // Incoming card visible right position par aayega.
            setCardPosition(incomingCard, 2);

        } else {

            // New card left side se enter karega.
            const incomingProduct = getProduct(activeIndex - 3);
            const incomingCard = createCard(incomingProduct, -3);

            track.prepend(incomingCard);

            // Existing cards right side move hongi.
            existingCards.forEach(card => {
                const oldOffset = Number(card.dataset.offset);
                setCardPosition(card, oldOffset + 1);
            });
            // Incoming card visible left position par aayega.
            setCardPosition(incomingCard, -2);
        }

        // Update active product index.
        activeIndex =
            (activeIndex + direction + reelsProducts.length) %
            reelsProducts.length;
        window.setTimeout(() => {
            // Remove cards outside visible area.
            track.querySelectorAll(".shop-reels-card").forEach(card => {
                const offset = Number(card.dataset.offset);
                if (offset < -2 || offset > 2) {
                    card.remove();
                }
            });

            // Reset final card positions.
            [
                ...track.querySelectorAll(".shop-reels-card")
            ].forEach(card => {
                const offset = Number(card.dataset.offset);
                setCardPosition(card, offset, false);
            });
            playCenterVideo();
            isAnimating = false;
        }, ANIMATION_DURATION);
    }

    /* =========================================
       PREVIOUS / NEXT BUTTONS
    ========================================= */

    const previousButton = document.getElementById("reels-prev");
    const nextButton = document.getElementById("reels-next");

    if (previousButton) {
        previousButton.addEventListener("click", () => {
            moveCarousel(-1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener("click", () => {
            moveCarousel(1);
        });
    }

    /* =========================================
       MOBILE CAROUSEL
    ========================================= */

    function renderMobileCarousel() {

        track.innerHTML = "";

        reelsProducts.forEach((product, index) => {

            const card = document.createElement("div");

            card.className = "shop-reels-card";

            const video = document.createElement("video");

            video.src = product.video;
            video.muted = true;
            video.playsInline = true;
            video.preload = "metadata";

            const playIcon = document.createElement("div");

            playIcon.className = "shop-reels-card-play";

            playIcon.innerHTML = `
                <span class="material-symbols-outlined">play_arrow</span>
            `;

            const info = document.createElement("div");

            info.className = "shop-reels-card-info";

            const title = document.createElement("h3");
            title.textContent = product.title;

            const price = document.createElement("span");
            price.textContent = money(product.price);

            info.append(title, price);

            card.append(video, playIcon, info);

            card.addEventListener("click", () => {

                activeIndex = index;

                openPopup(product);
            });

            track.appendChild(card);
        });
    }

    /* =========================================
       RESPONSIVE CAROUSEL
    ========================================= */

    function renderCarousel() {

        isMobile = window.matchMedia("(max-width: 650px)").matches;

        if (isMobile) {
            renderMobileCarousel();
        } else {
            renderDesktopCarousel();
        }
    }

    renderCarousel();

    window.addEventListener("resize", () => {

        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(() => {

            const nowMobile =
                window.matchMedia("(max-width: 650px)").matches;

            if (nowMobile !== isMobile) {

                isAnimating = false;

                renderCarousel();
            }

        }, 200);
    });

    /* =========================================
       POPUP OPEN
    ========================================= */

    function openPopup(product) {

        currentProduct = product;
        hasAutoAdvanced = false;

        const productDiscount = discount(product);
        updateMobileProductThumb(product);

        const popupGallery = document.getElementById("reels-popup-gallery");
        if (popupGallery) {
            popupGallery.replaceChildren();
            (product.images || []).forEach((image, index) => {
                const img = document.createElement("img");
                img.src = image;
                img.alt = `${product.title} image ${index + 1}`;
                popupGallery.appendChild(img);
            });
        }

        if (popupTitle) {
            popupTitle.textContent = product.title;
        }

        if (popupPrice) {
            popupPrice.textContent = money(product.price);
        }

        if (popupOldPrice) {

            popupOldPrice.textContent = product.oldPrice
                ? money(product.oldPrice)
                : "";

            popupOldPrice.style.display =
                product.oldPrice ? "inline" : "none";
        }

        if (popupDiscount) {

            popupDiscount.textContent = productDiscount
                ? productDiscount + "% OFF"
                : "";

            popupDiscount.style.display =
                productDiscount ? "inline-flex" : "none";
        }

        // Mobile product details
        if (mobileTitle) {
            mobileTitle.textContent = product.title;
        }

        if (mobilePrice) {
            mobilePrice.textContent = money(product.price);
        }

        if (mobileOldPrice) {

            mobileOldPrice.textContent = product.oldPrice
                ? money(product.oldPrice)
                : "";

            mobileOldPrice.style.display =
                product.oldPrice ? "inline" : "none";
        }

        if (mobileDiscount) {

            mobileDiscount.textContent = productDiscount
                ? productDiscount + "% OFF"
                : "";

            mobileDiscount.style.display =
                productDiscount ? "inline-flex" : "none";
        }

        // Load popup video
        popupVideo.pause();
        popupVideo.loop = false;
        popupVideo.removeAttribute("loop");
        popupVideo.src = product.video;
        popupVideo.muted = isMuted;
        popupVideo.currentTime = 0;

        popup.classList.add("active");
        document.body.style.overflow = "hidden";

        if (progressFill) {
            progressFill.style.width = "0%";
        }

        popupVideo.load();

        popupVideo.play().catch(() => {
            showToast("Tap the video to play");
        });

        const moreMenu = document.getElementById("reels-more-menu");

        if (moreMenu) {
            moreMenu.classList.remove("active");
        }
    }

    /* =========================================
       POPUP CLOSE
    ========================================= */

    function closePopup() {

        popup.classList.remove("active");

        document.body.style.overflow = "";

        popupVideo.pause();
        popupVideo.removeAttribute("src");
        popupVideo.load();

        currentProduct = null;
        hasAutoAdvanced = false;

        if (progressFill) {
            progressFill.style.width = "0%";
        }
    }
    /* =========================================
   POPUP OPEN
========================================= */

    function openPopup(product) {

        currentProduct = product;
        hasAutoAdvanced = false;

        const productDiscount = discount(product);
        updateMobileProductThumb(product);

        const popupGallery = document.getElementById("reels-popup-gallery");
        if (popupGallery) {
            popupGallery.replaceChildren();
            (product.images || []).forEach((image, index) => {
                const img = document.createElement("img");
                img.src = image;
                img.alt = `${product.title} image ${index + 1}`;
                popupGallery.appendChild(img);
            });
        }

        if (popupTitle) {
            popupTitle.textContent = product.title;
        }

        if (popupPrice) {
            popupPrice.textContent = money(product.price);
        }

        if (popupOldPrice) {

            popupOldPrice.textContent = product.oldPrice
                ? money(product.oldPrice)
                : "";

            popupOldPrice.style.display =
                product.oldPrice ? "inline" : "none";
        }

        if (popupDiscount) {

            popupDiscount.textContent = productDiscount
                ? productDiscount + "% OFF"
                : "";

            popupDiscount.style.display =
                productDiscount ? "inline-block" : "none";
        }

        if (mobileTitle) {
            mobileTitle.textContent = product.title;
        }

        if (mobilePrice) {
            mobilePrice.textContent = money(product.price);
        }

        if (mobileOldPrice) {

            mobileOldPrice.textContent = product.oldPrice
                ? money(product.oldPrice)
                : "";

            mobileOldPrice.style.display =
                product.oldPrice ? "inline" : "none";
        }

        if (mobileDiscount) {

            mobileDiscount.textContent = productDiscount
                ? productDiscount + "% OFF"
                : "";

            mobileDiscount.style.display =
                productDiscount ? "inline" : "none";
        }

        // Popup videos must finish so the next product can autoplay.
        popupVideo.pause();
        popupVideo.loop = false;
        popupVideo.removeAttribute("loop");

        popupVideo.src = product.video;
        popupVideo.muted = isMuted;
        popupVideo.currentTime = 0;

        popup.classList.add("active");

        document.body.style.overflow = "hidden";

        if (progressFill) {
            progressFill.style.width = "0%";
        }

        popupVideo.load();

        popupVideo.play().catch(() => {
            showToast("Tap the video to play");
        });

        const moreMenu = document.getElementById("reels-more-menu");

        if (moreMenu) {
            moreMenu.classList.remove("active");
        }
    }

    /* =========================================
       POPUP CLOSE
    ========================================= */

    function closePopup() {

        popup.classList.remove("active");

        popupVideo.pause();

        popupVideo.removeAttribute("src");

        popupVideo.load();

        document.body.style.overflow = "";

        if (progressFill) {
            progressFill.style.width = "0%";
        }

        currentProduct = null;

        playCenterVideo();
    }
    const popupClose = document.getElementById("reels-popup-close");

    if (popupClose) {
        popupClose.addEventListener("click", closePopup);
    }

    popup.addEventListener("click", event => {

        if (event.target === popup) {
            closePopup();
        }

    });

    document.addEventListener("keydown", event => {

        if (
            event.key === "Escape" &&
            popup.classList.contains("active")
        ) {
            closePopup();
        }

    });


    /* =========================================
       POPUP NEXT / PREVIOUS
    ========================================= */

    const popupPrev = document.getElementById("reels-popup-prev");
    const popupNext = document.getElementById("reels-popup-next");

    function changePopupProduct(direction) {

        if (!currentProduct || reelsProducts.length === 0) return;

        const currentIndex = reelsProducts.findIndex(
            product => product.id === currentProduct.id
        );

        if (currentIndex === -1) return;

        let newIndex = currentIndex + direction;

        // Infinite navigation: last -> first, first -> last.
        if (newIndex >= reelsProducts.length) {
            newIndex = 0;
        }

        if (newIndex < 0) {
            newIndex = reelsProducts.length - 1;
        }

        activeIndex = newIndex;
        openPopup(reelsProducts[newIndex]);
    }


    // Previous Button
    if (popupPrev) {

        popupPrev.addEventListener("click", event => {

            event.stopPropagation();

            changePopupProduct(-1);

        });

    }


    // Next Button
    if (popupNext) {

        popupNext.addEventListener("click", event => {

            event.stopPropagation();

            changePopupProduct(1);

        });

    }


    // Keyboard Navigation
    document.addEventListener("keydown", event => {

        if (!popup.classList.contains("active")) return;

        // Keyboard navigation is for desktop only.
        if (window.matchMedia("(max-width: 767px)").matches) return;

        if (event.key === "ArrowRight") {
            changePopupProduct(1);
        }

        if (event.key === "ArrowLeft") {
            changePopupProduct(-1);
        }

    });

    /* =========================================
       MOBILE VERTICAL SWIPE
       Swipe up = Next product
       Swipe down = Previous product
       Pointer events also allow desktop device-mode testing.
    ========================================= */

    const swipeArea = popupVideo.closest(".shop-reels-popup-video") || popupVideo;
    const SWIPE_THRESHOLD = 55;

    let swipeStartX = 0;
    let swipeStartY = 0;
    let swipePointerId = null;

    swipeArea.addEventListener("pointerdown", event => {

        if (!popup.classList.contains("active")) return;
        if (event.target.closest("button")) return;
        if (event.pointerType === "mouse" && event.button !== 0) return;

        swipeStartX = event.clientX;
        swipeStartY = event.clientY;
        swipePointerId = event.pointerId;

    });

    swipeArea.addEventListener("pointerup", event => {

        if (swipePointerId === null || event.pointerId !== swipePointerId) return;

        swipePointerId = null;

        if (!popup.classList.contains("active")) return;

        const differenceX = event.clientX - swipeStartX;
        const differenceY = event.clientY - swipeStartY;

        if (
            Math.abs(differenceY) < SWIPE_THRESHOLD ||
            Math.abs(differenceY) <= Math.abs(differenceX)
        ) {
            return;
        }

        if (differenceY < 0) {
            changePopupProduct(1);
        } else {
            changePopupProduct(-1);
        }

    });

    swipeArea.addEventListener("pointercancel", () => {
        swipePointerId = null;
    });

    /* =========================================
       VIDEO PROGRESS
    ========================================= */

    popupVideo.addEventListener("timeupdate", () => {

        if (!popupVideo.duration || !progressFill) return;

        const progress =
            (popupVideo.currentTime / popupVideo.duration) * 100;

        progressFill.style.width = progress + "%";

        // Fallback: some mobile browsers may not reliably dispatch "ended".
        if (progress >= 99.5 && !hasAutoAdvanced) {
            hasAutoAdvanced = true;
            changePopupProduct(1);
        }

    });

    // Primary auto-next trigger when the popup video finishes naturally.
    popupVideo.addEventListener("ended", () => {

        if (!popup.classList.contains("active")) return;
        if (!currentProduct || hasAutoAdvanced) return;
        if (!popupVideo.ended) return;

        hasAutoAdvanced = true;
        changePopupProduct(1);

    });

    /* =========================================
       MUTE / UNMUTE
    ========================================= */

    const muteButton = document.getElementById("reels-mute");

    if (muteButton) {

        muteButton.addEventListener("click", () => {

            isMuted = !isMuted;

            popupVideo.muted = isMuted;

            const icon = muteButton.querySelector(
                ".material-symbols-outlined"
            );

            if (icon) {
                icon.textContent = isMuted
                    ? "volume_off"
                    : "volume_up";
            }

        });
    }
    /* =========================================
   WISHLIST
========================================= */

    function toggleWishlist(button) {

        button.classList.toggle("active");

        const active = button.classList.contains("active");

        const icon = button.querySelector(
            ".material-symbols-outlined"
        );

        if (icon) {
            icon.textContent = active
                ? "favorite"
                : "favorite_border";
        }

        showToast(
            active
                ? "Added to wishlist"
                : "Removed from wishlist"
        );
    }

    const mobileWishlist =
        document.getElementById("reels-mobile-wishlist");

    const desktopWishlist =
        document.getElementById("reels-desktop-wishlist");

    if (mobileWishlist) {

        mobileWishlist.addEventListener("click", function () {
            toggleWishlist(this);
        });

    }

    if (desktopWishlist) {

        desktopWishlist.addEventListener("click", function () {
            toggleWishlist(this);
        });

    }

    /* =========================================
       LIKE BUTTON
    ========================================= */

    const mobileLike =
        document.getElementById("reels-mobile-like");

    if (mobileLike) {

        mobileLike.addEventListener("click", function () {

            this.classList.toggle("active");

            const icon = this.querySelector(
                ".material-symbols-outlined"
            );

            if (icon) {

                icon.textContent =
                    this.classList.contains("active")
                        ? "thumb_up"
                        : "thumb_up_off_alt";
            }

        });
    }

    /* =========================================
       ADD TO CART

       Connect this event to your actual
       website cart functionality.
    ========================================= */

    function addToCart() {

        if (!currentProduct) return;

        const cartProduct = {
            id: currentProduct.id,
            name: currentProduct.title,
            price: currentProduct.price,
            quantity: 1
        };

        document.dispatchEvent(
            new CustomEvent("vasuh:add-to-cart", {
                detail: cartProduct
            })
        );

        showToast(currentProduct.title + " selected");
    }

    const mobileCart =
        document.getElementById("reels-mobile-cart");

    const desktopCart =
        document.getElementById("reels-desktop-cart");

    if (mobileCart) {
        mobileCart.addEventListener("click", addToCart);
    }

    if (desktopCart) {
        desktopCart.addEventListener("click", addToCart);
    }

    /* =========================================
       THREE DOT MENU
    ========================================= */

    const moreButton = document.getElementById("reels-more");

    const moreMenu = document.getElementById("reels-more-menu");

    if (moreButton && moreMenu) {

        moreButton.addEventListener("click", event => {

            event.stopPropagation();

            moreMenu.classList.toggle("active");
        });

        moreMenu.addEventListener("click", async event => {

            const button = event.target.closest(
                "button[data-action]"
            );

            if (!button || !currentProduct) return;

            const action = button.dataset.action;

            moreMenu.classList.remove("active");

            if (action === "bag") {

                closePopup();

                window.location.href = "/cart";

            } else if (action === "share") {

                const shareData = {
                    title: currentProduct.title,
                    text: "Check out this jewellery from Vasuh Jewels!",
                    url: currentProduct.productUrl || window.location.href
                };

                if (navigator.share) {

                    try {
                        await navigator.share(shareData);
                    } catch (error) {
                        // User cancelled sharing.
                    }

                } else if (navigator.clipboard) {

                    try {

                        await navigator.clipboard.writeText(
                            shareData.url
                        );

                        showToast("Product link copied");

                    } catch (error) {

                        showToast("Unable to copy product link");
                    }

                } else {

                    showToast(
                        "Sharing is not supported on this browser"
                    );
                }

            } else if (action === "product") {

                if (currentProduct.productUrl) {

                    window.location.href =
                        currentProduct.productUrl;

                } else {

                    showToast(
                        "Product page URL not added yet"
                    );
                }
            }

        });

        document.addEventListener("click", event => {

            if (
                !moreMenu.contains(event.target) &&
                !moreButton.contains(event.target)
            ) {
                moreMenu.classList.remove("active");
            }

        });
    }

});
