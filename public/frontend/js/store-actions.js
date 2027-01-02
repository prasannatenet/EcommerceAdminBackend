document.addEventListener('DOMContentLoaded', () => {
    const drawer = document.querySelector('[data-store-drawer]');
    if (!drawer) return;

    let toastTimer;
    const announce = (message, isError = false) => {
        let toast = document.querySelector('[data-store-action-toast]');
        if (!toast) {
            toast = document.createElement('div');
            toast.dataset.storeActionToast = '';
            toast.className = 'store-action-toast';
            toast.setAttribute('role', 'status');
            document.body.append(toast);
        }
        toast.textContent = message;
        toast.classList.toggle('is-error', isError);
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
    };

    const send = async (url, productId) => {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 }),
        });
        const result = await response.json();
        if (!response.ok) {
            const validationMessage = Object.values(result.errors || {}).flat()[0];
            throw new Error(result.message || validationMessage || 'Could not save this item. Please try again.');
        }
        return result;
    };

    const openDrawer = (type) => {
        document.querySelector(`[data-store-drawer-open="${type}"]`)?.click();
    };

    document.addEventListener('vasuh:add-to-cart', async (event) => {
        const productId = event.detail?.id;
        if (!productId) {
            announce('Could not add this item to your cart.', true);
            return;
        }
        const productCard = document.querySelector(`.jewellery-product-card[data-product-id="${productId}"]`);
        const button = productCard?.querySelector('[data-add-cart-trigger]');
        const url = productCard?.dataset.addCartUrl || drawer.dataset.cartAddUrl;
        if (button?.disabled) return;
        if (button) button.disabled = true;

        try {
            await send(url, productId);
            announce(`${event.detail.name || 'Item'} added to your cart.`);
            openDrawer('cart');
        } catch (error) {
            announce(error.message, true);
        } finally {
            if (button) button.disabled = false;
        }
    });

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-add-wishlist-trigger]');
        if (!button) return;
        const productCard = button.closest('[data-product-id]');
        const productId = productCard?.dataset.productId;
        const url = productCard?.dataset.addWishlistUrl
            || drawer.dataset.wishlistAddUrlTemplate.replace('__PRODUCT_ID__', encodeURIComponent(productId || ''));
        if (!productId || button.disabled) return;
        event.preventDefault();
        button.disabled = true;

        try {
            await send(url, productId);
            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');
            button.setAttribute('aria-label', `Added ${productCard.querySelector('.jewellery-product-name')?.textContent.trim() || 'item'} to wishlist`);
            announce('Added to your wishlist.');
            openDrawer('wishlist');
        } catch (error) {
            announce(error.message, true);
        } finally {
            button.disabled = false;
        }
    });
});
