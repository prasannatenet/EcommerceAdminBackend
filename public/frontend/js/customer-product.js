document.addEventListener('DOMContentLoaded', () => {
    const mainPhoto = document.querySelector('.product-photo-primary');
    const zoomWindow = document.querySelector('.product-zoom');
    const zoomLens = document.querySelector('.product-zoom-lens');
    const imageStage = document.querySelector('.product-image-stage');
    const stickyProductImage = document.querySelector('.sticky-buy-bar__image');

    if (mainPhoto && zoomWindow && zoomLens && imageStage) {
        const updateZoomImage = () => {
            zoomWindow.style.backgroundImage = `url("${mainPhoto.currentSrc || mainPhoto.src}")`;
            if (stickyProductImage) stickyProductImage.src = mainPhoto.src;
        };
        updateZoomImage();
        mainPhoto.addEventListener('load', updateZoomImage);

        document.querySelectorAll('.thumbnail').forEach(thumbnail => {
            thumbnail.addEventListener('click', () => {
                const selectedPhoto = thumbnail.querySelector('img');
                if (!selectedPhoto) return;
                mainPhoto.src = selectedPhoto.src;
                document.querySelectorAll('.thumbnail').forEach(item => {
                    const isSelected = item === thumbnail;
                    item.classList.toggle('is-active', isSelected);
                    item.setAttribute('aria-pressed', String(isSelected));
                });
                updateZoomImage();
            });
        });

        imageStage.addEventListener('mousemove', event => {
            const bounds = imageStage.getBoundingClientRect();
            const lensWidth = zoomLens.offsetWidth;
            const lensHeight = zoomLens.offsetHeight;
            const lensLeft = Math.max(0, Math.min(event.clientX - bounds.left - lensWidth / 2, bounds.width - lensWidth));
            const lensTop = Math.max(0, Math.min(event.clientY - bounds.top - lensHeight / 2, bounds.height - lensHeight));
            zoomLens.style.left = `${lensLeft}px`;
            zoomLens.style.top = `${lensTop}px`;
            zoomWindow.style.backgroundPosition = `${lensLeft / Math.max(1, bounds.width - lensWidth) * 100}% ${lensTop / Math.max(1, bounds.height - lensHeight) * 100}%`;
        });
    }

    const quantityDisplays = document.querySelectorAll('.product-detail__quantity > span, .sticky-buy-bar__quantity > span');
    let quantity = 1;
    document.querySelectorAll('.product-detail__quantity button, .sticky-buy-bar__quantity button').forEach(button => {
        button.addEventListener('click', () => {
            quantity = Math.max(1, Math.min(999, quantity + (button.getAttribute('aria-label')?.startsWith('Increase') ? 1 : -1)));
            quantityDisplays.forEach(display => { display.textContent = String(quantity); });
        });
    });

    const productButtons = document.querySelector('.product-btns');
    const stickyBuyBar = document.querySelector('.sticky-buy-bar');
    if (productButtons && stickyBuyBar) {
        const syncStickyBar = () => {
            const isVisible = productButtons.getBoundingClientRect().bottom < 0 && window.scrollY > 0;
            stickyBuyBar.classList.toggle('is-visible', isVisible);
            stickyBuyBar.setAttribute('aria-hidden', String(!isVisible));
        };
        window.addEventListener('scroll', syncStickyBar, { passive: true });
        window.addEventListener('resize', syncStickyBar);
        syncStickyBar();
    }

    document.querySelector('.sticky-buy-bar__add')?.addEventListener('click', () => {
        document.querySelector('.product-btns .add-to-cart')?.click();
    });
    document.querySelector('.sticky-buy-bar__order')?.addEventListener('click', () => {
        document.querySelector('.product-btns .buy-now')?.click();
    });

    const cartForm = document.querySelector('#product-cart-form');
    const submitCart = intent => {
        if (!cartForm) return;
        cartForm.querySelector('[name="quantity"]').value = String(quantity);
        cartForm.querySelector('[name="intent"]').value = intent;
        cartForm.submit();
    };
    document.querySelector('.product-btns .add-to-cart')?.addEventListener('click', () => submitCart(''));
    document.querySelector('.product-btns .buy-now')?.addEventListener('click', () => submitCart('checkout'));
    document.querySelector('.product-btns .like-btn')?.addEventListener('click', () => {
        document.querySelector('#product-wishlist-form')?.submit();
    });

    if (typeof Swiper !== 'undefined') {
        new Swiper('.frequently-bought__viewport', {
            slidesPerView: 1,
            spaceBetween: 12,
            navigation: { prevEl: '.frequently-bought__prev', nextEl: '.frequently-bought__next' },
            breakpoints: { 480: { slidesPerView: 2 }, 768: { slidesPerView: 3 } },
        });
        new Swiper('.related-products__viewport', {
            slidesPerView: 1.2,
            spaceBetween: 14,
            navigation: { prevEl: '.related-products__prev', nextEl: '.related-products__next' },
            breakpoints: {
                480: { slidesPerView: 2, spaceBetween: 16 },
                768: { slidesPerView: 3, spaceBetween: 18 },
                1100: { slidesPerView: 4, spaceBetween: 20 },
            },
        });
    }

    document.querySelectorAll('.coupon-card__copy').forEach(button => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.coupon);
                button.textContent = 'Copied';
                window.setTimeout(() => { button.textContent = 'Copy'; }, 1800);
            } catch {
                button.textContent = button.dataset.coupon;
            }
        });
    });

    document.querySelector('[data-pincode-check]')?.addEventListener('submit', event => {
        event.preventDefault();
        const result = document.querySelector('.delivery-options__result');
        if (result) result.hidden = false;
    });
});
