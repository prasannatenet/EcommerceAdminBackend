document.addEventListener('DOMContentLoaded', () => {
    const mainPhoto = document.querySelector('.product-photo-primary');
    const zoomWindow = document.querySelector('.product-zoom');
    const imageStage = document.querySelector('.product-image-stage');
    const zoomLens = document.querySelector('.product-zoom-lens');
    const productVideo = document.querySelector('.product-video');

    document.querySelectorAll('.thumbnail').forEach((thumbnail) => {
        thumbnail.addEventListener('click', () => {
            const selectedPhoto = thumbnail.querySelector('img');

            if (!selectedPhoto && !thumbnail.dataset.videoUrl) {
                return;
            }

            if (productVideo) {
                productVideo.pause();
                productVideo.hidden = Boolean(selectedPhoto);
            }
            imageStage?.classList.toggle('is-video', !selectedPhoto);

            if (selectedPhoto && mainPhoto) {
                mainPhoto.src = selectedPhoto.src;
                mainPhoto.hidden = false;
                if (zoomWindow) {
                    zoomWindow.style.backgroundImage = `url("${selectedPhoto.src}")`;
                }
            } else if (productVideo) {
                if (mainPhoto) {
                    mainPhoto.hidden = true;
                }
                if (productVideo.src !== thumbnail.dataset.videoUrl) {
                    productVideo.src = thumbnail.dataset.videoUrl;
                    productVideo.load();
                }
                productVideo.play().catch(() => {});
            }

            document.querySelector('.thumbnail.is-active')?.classList.remove('is-active');
            thumbnail.classList.add('is-active');
            thumbnail.setAttribute('aria-pressed', 'true');
            document.querySelectorAll('.thumbnail:not(.is-active)').forEach((inactiveThumbnail) => {
                inactiveThumbnail.setAttribute('aria-pressed', 'false');
            });
        });
    });

    if (mainPhoto && imageStage && zoomWindow && zoomLens) {
        const updateZoomImage = () => {
            zoomWindow.style.backgroundImage = `url("${mainPhoto.currentSrc || mainPhoto.src}")`;
        };

        updateZoomImage();
        mainPhoto.addEventListener('load', updateZoomImage);
        imageStage.addEventListener('mousemove', (event) => {
            const bounds = imageStage.getBoundingClientRect();
            const lensWidth = zoomLens.offsetWidth;
            const lensHeight = zoomLens.offsetHeight;
            const lensLeft = Math.max(0, Math.min(event.clientX - bounds.left - lensWidth / 2, bounds.width - lensWidth));
            const lensTop = Math.max(0, Math.min(event.clientY - bounds.top - lensHeight / 2, bounds.height - lensHeight));

            zoomLens.style.left = `${lensLeft}px`;
            zoomLens.style.top = `${lensTop}px`;
            zoomWindow.style.backgroundPosition = `${(lensLeft / (bounds.width - lensWidth)) * 100}% ${(lensTop / (bounds.height - lensHeight)) * 100}%`;
        });
    }

    const mainQuantity = document.querySelector('.product-detail__quantity > span');
    const quantityInput = document.querySelector('#product-cart-form [name="quantity"]');
    const stickyBuyBar = document.querySelector('.sticky-buy-bar');
    const stickyQuantity = document.querySelector('.sticky-buy-bar__quantity > span');
    const stickyProductImage = document.querySelector('.sticky-buy-bar__image');
    const updateQuantity = (change) => {
        if (!mainQuantity) {
            return;
        }

        const quantity = Math.max(1, Math.min(999, (Number(mainQuantity.textContent) || 1) + change));
        mainQuantity.textContent = String(quantity);
        if (quantityInput) {
            quantityInput.value = String(quantity);
        }
        if (stickyQuantity) {
            stickyQuantity.textContent = String(quantity);
        }
    };

    document.querySelectorAll('.product-detail__quantity button, .sticky-buy-bar__quantity button').forEach((button, index) => {
        button.addEventListener('click', () => updateQuantity(index % 2 === 0 ? -1 : 1));
    });

    const syncStickyBar = () => {
        const productButtons = document.querySelector('.product-btns');
        if (!productButtons || !stickyBuyBar) {
            return;
        }

        const showStickyBar = productButtons.getBoundingClientRect().bottom < 0 && window.scrollY > 0;
        stickyBuyBar.classList.toggle('is-visible', showStickyBar);
        stickyBuyBar.setAttribute('aria-hidden', String(!showStickyBar));

        if (stickyProductImage && mainPhoto) {
            stickyProductImage.src = mainPhoto.src;
        }
        if (stickyQuantity && mainQuantity) {
            stickyQuantity.textContent = mainQuantity.textContent;
        }
    };

    if (stickyBuyBar) {
        window.addEventListener('scroll', syncStickyBar, { passive: true });
        window.addEventListener('resize', syncStickyBar);
        syncStickyBar();
    }

    const cartForm = document.querySelector('#product-cart-form');
    const addToCartButton = document.querySelector('.product-btns .add-to-cart');
    const buyNowButton = document.querySelector('.product-btns .buy-now');
    const wishlistForm = document.querySelector('#product-wishlist-form');

    const actionMessage = document.querySelector('[data-product-action-message]');
    const showActionError = (message) => {
        if (!actionMessage) return;
        actionMessage.textContent = message;
        actionMessage.hidden = false;
        actionMessage.classList.add('is-error');
    };
    const submitAjaxForm = async (form, button) => {
        if (!form) return;
        const originalDisabledState = button?.disabled ?? false;
        if (button) button.disabled = true;
        try {
            const response = await fetch(form.action, {
                method: form.method.toUpperCase(),
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const result = await response.json();
            if (!response.ok) {
                const validationMessage = Object.values(result.errors || {}).flat()[0];
                throw new Error(result.message || validationMessage || 'Please try again.');
            }
            document.querySelector(`[data-store-drawer-open="${form === cartForm ? 'cart' : 'wishlist'}"]`)?.click();
            return result;
        } catch (error) {
            showActionError(error.message || 'Could not save this item. Please try again.');
            return null;
        } finally {
            if (button) button.disabled = originalDisabledState;
        }
    };

    cartForm?.addEventListener('submit', (event) => {
        const intent = cartForm.querySelector('[name="intent"]')?.value;
        if (intent === 'checkout') return;
        event.preventDefault();
        submitAjaxForm(cartForm, addToCartButton);
    });

    addToCartButton?.addEventListener('click', () => {
        if (!cartForm) return;
        cartForm.querySelector('[name="intent"]').value = '';
        cartForm.requestSubmit();
    });

    buyNowButton?.addEventListener('click', () => {
        if (!cartForm) {
            return;
        }

        cartForm.querySelector('[name="intent"]').value = 'checkout';
        cartForm.requestSubmit();
    });

    document.querySelector('.product-btns .like-btn')?.addEventListener('click', async (event) => {
        if (!wishlistForm) return;
        event.preventDefault();
        const button = event.currentTarget;
        const result = await submitAjaxForm(wishlistForm, button);
        if (result) {
            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');
            button.setAttribute('aria-label', 'Added to wishlist');
        }
    });
    document.querySelector('.sticky-buy-bar__add')?.addEventListener('click', () => addToCartButton?.click());
    document.querySelector('.sticky-buy-bar__order')?.addEventListener('click', () => buyNowButton?.click());

    if (typeof Swiper !== 'undefined') {
        const frequentlyBought = document.querySelector('.frequently-bought__viewport');
        if (frequentlyBought) {
            new Swiper(frequentlyBought, {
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
        }

        const relatedProducts = document.querySelector('.related-products__viewport');
        if (relatedProducts) {
            new Swiper(relatedProducts, {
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
        }
    }

    document.querySelectorAll('.coupon-card__copy').forEach((copyButton) => {
        copyButton.addEventListener('click', async () => {
            const couponCode = copyButton.dataset.coupon || '';
            try {
                await navigator.clipboard.writeText(couponCode);
                copyButton.textContent = 'Copied';
                window.setTimeout(() => { copyButton.textContent = 'Copy'; }, 1800);
            } catch {
                copyButton.textContent = couponCode;
            }
        });
    });
});
