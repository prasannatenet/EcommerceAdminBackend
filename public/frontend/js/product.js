// Updates the footer year when a year element exists on this page.
        const yearElement = document.getElementById('year');
        if (yearElement) yearElement.textContent = new Date().getFullYear();

        // Product gallery: clicking a thumbnail changes the main product image.
        document.querySelectorAll('.thumbnail').forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => {
                const selectedPhoto = thumbnail.querySelector('img');
                const mainPhoto = document.querySelector('.product-photo-primary');
                mainPhoto.src = selectedPhoto.src;
                document.querySelector('.product-zoom').style.backgroundImage = `url("${selectedPhoto.src}")`;
                document.querySelector('.thumbnail.is-active')?.classList.remove('is-active');
                thumbnail.classList.add('is-active');
            });
        });

        // Product image zoom: moves the zoomed image position with the pointer.
        const imageStage = document.querySelector('.product-image-stage');
        const zoomWindow = document.querySelector('.product-zoom');
        const zoomLens = document.querySelector('.product-zoom-lens');
        const mainPhoto = document.querySelector('.product-photo-primary');
        // Set the zoom image immediately so it works before a thumbnail is clicked.
        zoomWindow.style.backgroundImage = `url("${mainPhoto.currentSrc || mainPhoto.src}")`;
        mainPhoto.addEventListener('load', () => {
            zoomWindow.style.backgroundImage = `url("${mainPhoto.currentSrc || mainPhoto.src}")`;
        });
        imageStage.addEventListener('mousemove', event => {
            const bounds = imageStage.getBoundingClientRect();
            const pointerX = event.clientX - bounds.left;
            const pointerY = event.clientY - bounds.top;
            const lensWidth = zoomLens.offsetWidth;
            const lensHeight = zoomLens.offsetHeight;
            const lensLeft = Math.max(0, Math.min(pointerX - lensWidth / 2, bounds.width - lensWidth));
            const lensTop = Math.max(0, Math.min(pointerY - lensHeight / 2, bounds.height - lensHeight));
            zoomLens.style.left = `${lensLeft}px`;
            zoomLens.style.top = `${lensTop}px`;
            const x = (lensLeft / (bounds.width - lensWidth)) * 100;
            const y = (lensTop / (bounds.height - lensHeight)) * 100;
            zoomWindow.style.backgroundPosition = `${x}% ${y}%`;
        });

        // Sticky purchase bar: show it after the original product buttons scroll away,
        // then keep its image and quantity in sync with the main product area.
        const productButtons = document.querySelector('.product-btns');
        const stickyBuyBar = document.querySelector('.sticky-buy-bar');
        const mainQuantity = document.querySelector('.product-detail__quantity span');
        const stickyQuantity = document.querySelector('.sticky-buy-bar__quantity span');
        const stickyProductImage = document.querySelector('.sticky-buy-bar__image');
        const syncStickyBar = () => {
            const buttonsBounds = productButtons.getBoundingClientRect();
            const showStickyBar = buttonsBounds.bottom < 0 && window.scrollY > 0;
            stickyBuyBar.classList.toggle('is-visible', showStickyBar);
            stickyBuyBar.setAttribute('aria-hidden', String(!showStickyBar));
            stickyProductImage.src = document.querySelector('.product-photo-primary').src;
            stickyQuantity.textContent = mainQuantity.textContent;
        };
        window.addEventListener('scroll', syncStickyBar, { passive: true });
        window.addEventListener('resize', syncStickyBar);
        syncStickyBar();

        // Sticky bar quantity controls update the main product quantity.
        document.querySelectorAll('.sticky-buy-bar__quantity button').forEach((button, index) => {
            button.addEventListener('click', () => {
                const currentQuantity = Number(mainQuantity.textContent) || 1;
                mainQuantity.textContent = String(index === 0 ? Math.max(1, currentQuantity - 1) : currentQuantity + 1);
                stickyQuantity.textContent = mainQuantity.textContent;
            });
        });
        document.querySelector('.sticky-buy-bar__add').addEventListener('click', () => {
            document.querySelector('.product-btns .add-to-cart').click();
        });

        // Frequently Bought Together Swiper: 1 card on phones, 2 on tablets, 3 on desktop.
        new Swiper('.frequently-bought__viewport', {
            slidesPerView: 1,
            spaceBetween: 12,
            navigation: {
                prevEl: '.frequently-bought__prev',
                nextEl: '.frequently-bought__next'
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 }
            }
        });

        new Swiper('.related-products__viewport', {
            slidesPerView: 1.2,
            spaceBetween: 14,
            navigation: {
                prevEl: '.related-products__prev',
                nextEl: '.related-products__next'
            },
            breakpoints: {
                480: { slidesPerView: 2, spaceBetween: 16 },
                768: { slidesPerView: 3, spaceBetween: 18 },
                1100: { slidesPerView: 4, spaceBetween: 20 }
            }
        });

        // Coupon button copies the offer code when clipboard access is available.
        document.querySelector('.coupon-card__copy').addEventListener('click', async event => {
            const copyButton = event.currentTarget;
            const couponCode = copyButton.dataset.coupon;
            try {
                await navigator.clipboard.writeText(couponCode);
                copyButton.textContent = 'Copied';
                window.setTimeout(() => { copyButton.textContent = 'Copy'; }, 1800);
            } catch {
                copyButton.textContent = couponCode;
            }
        });

