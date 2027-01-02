document.addEventListener('DOMContentLoaded', () => {
    const backdrop = document.querySelector('[data-store-drawer]');
    if (!backdrop) return;

    const drawer = backdrop.querySelector('.store-drawer');
    const title = backdrop.querySelector('[data-store-drawer-title]');
    const content = backdrop.querySelector('[data-store-drawer-content]');
    const footer = backdrop.querySelector('[data-store-drawer-footer]');
    const closeButton = backdrop.querySelector('[data-store-drawer-close]');
    const endpoint = backdrop.dataset.drawerDataUrl;
    let activeType = 'cart';
    let previousFocus;

    const currency = (amount) => new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 2,
    }).format(Number(amount) || 0);

    const updateCounters = (data) => {
        document.querySelectorAll('[data-drawer-count="cart"]').forEach((counter) => {
            counter.textContent = String(data.cart.count || 0);
        });
        document.querySelectorAll('[data-drawer-count="wishlist"]').forEach((counter) => {
            counter.textContent = String(data.wishlist.count || 0);
            counter.hidden = !data.wishlist.count;
        });
    };

    const makeItem = (item, type) => {
        const row = document.createElement('article');
        row.className = 'store-drawer__item';

        const imageContainer = document.createElement('a');
        imageContainer.className = item.image ? 'store-drawer__image' : 'store-drawer__image-placeholder';
        imageContainer.href = item.url;
        if (item.image) {
            const image = document.createElement('img');
            image.src = item.image;
            image.alt = item.name;
            image.loading = 'lazy';
            imageContainer.append(image);
        } else {
            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined';
            icon.setAttribute('aria-hidden', 'true');
            icon.textContent = 'diamond';
            imageContainer.append(icon);
        }

        const information = document.createElement('div');
        information.className = 'store-drawer__item-info';
        const name = document.createElement('a');
        name.className = 'store-drawer__item-name';
        name.href = item.url;
        name.textContent = item.name;
        information.append(name);
        if (type === 'cart') {
            const quantity = document.createElement('div');
            quantity.className = 'store-drawer__quantity';
            const quantityLabel = document.createElement('span');
            quantityLabel.className = 'store-drawer__item-meta';
            quantityLabel.textContent = 'Qty';
            const decrease = document.createElement('button');
            decrease.type = 'button';
            decrease.className = 'store-drawer__quantity-button';
            decrease.dataset.drawerQuantityChange = '-1';
            decrease.dataset.quantityUrl = item.remove_url;
            decrease.disabled = item.quantity <= 1;
            decrease.setAttribute('aria-label', `Decrease ${item.name} quantity`);
            decrease.textContent = '−';
            const quantityValue = document.createElement('span');
            quantityValue.className = 'store-drawer__quantity-value';
            quantityValue.textContent = String(item.quantity);
            const increase = document.createElement('button');
            increase.type = 'button';
            increase.className = 'store-drawer__quantity-button';
            increase.dataset.drawerQuantityChange = '1';
            increase.dataset.quantityUrl = item.remove_url;
            increase.disabled = item.quantity >= 999;
            increase.setAttribute('aria-label', `Increase ${item.name} quantity`);
            increase.textContent = '+';
            quantity.append(quantityLabel, decrease, quantityValue, increase);
            information.append(quantity);
        }

        const price = document.createElement('span');
        price.className = 'store-drawer__item-price';
        price.textContent = currency(type === 'cart' ? item.line_total : item.price);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'store-drawer__remove';
        remove.dataset.drawerRemove = type;
        remove.dataset.removeUrl = item.remove_url;
        remove.setAttribute('aria-label', `Remove ${item.name} from ${type}`);
        const removeIcon = document.createElement('span');
        removeIcon.className = 'material-symbols-outlined';
        removeIcon.setAttribute('aria-hidden', 'true');
        removeIcon.textContent = 'close';
        remove.append(removeIcon);
        row.append(imageContainer, information, price, remove);
        return row;
    };

    const render = (data) => {
        const section = data[activeType];
        content.replaceChildren();
        if (!section.items.length) {
            const empty = document.createElement('p');
            empty.className = 'store-drawer__empty';
            empty.textContent = activeType === 'cart' ? 'Your cart is empty.' : 'Your wishlist is empty.';
            content.append(empty);
        } else {
            const list = document.createElement('div');
            list.className = 'store-drawer__list';
            section.items.forEach((item) => list.append(makeItem(item, activeType)));
            content.append(list);
        }

        footer.replaceChildren();
        if (activeType === 'cart' && section.items.length) {
            const subtotal = document.createElement('div');
            subtotal.className = 'store-drawer__subtotal';
            const label = document.createElement('span');
            label.textContent = `Subtotal (${section.count} items)`;
            const amount = document.createElement('span');
            amount.textContent = currency(section.subtotal);
            subtotal.append(label, amount);
            footer.append(subtotal);

            const checkout = document.createElement('a');
            checkout.className = 'store-drawer__action';
            checkout.href = backdrop.dataset.authenticated === 'true' ? backdrop.dataset.checkoutUrl : '#sign-in';
            if (backdrop.dataset.authenticated !== 'true') {
                checkout.dataset.openAuth = '';
            }
            checkout.textContent = 'Checkout';
            footer.append(checkout);
        }

        const action = document.createElement('a');
        action.className = activeType === 'cart' && section.items.length
            ? 'store-drawer__action store-drawer__action--secondary'
            : 'store-drawer__action';
        action.href = activeType === 'cart' ? backdrop.dataset.cartUrl : backdrop.dataset.wishlistUrl;
        action.textContent = activeType === 'cart' ? 'View cart' : 'View wishlist';
        footer.append(action);
        footer.hidden = false;
        updateCounters(data);
        document.dispatchEvent(new CustomEvent('vasuh:cart-updated', {
            detail: { subtotal: data.cart.subtotal, count: data.cart.count },
        }));
    };

    const loadData = async () => {
        content.replaceChildren();
        const loading = document.createElement('p');
        loading.className = 'store-drawer__loading';
        loading.textContent = 'Loading your items…';
        content.append(loading);
        footer.hidden = true;

        try {
            const response = await fetch(endpoint, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) throw new Error('Could not load your items.');
            render(await response.json());
        } catch {
            const error = document.createElement('p');
            error.className = 'store-drawer__empty';
            error.textContent = 'Your items could not be loaded. Please try again.';
            content.replaceChildren(error);
        }
    };

    const open = (type, trigger) => {
        activeType = type;
        previousFocus = trigger;
        title.textContent = type === 'cart' ? 'Your Cart' : 'Your Wishlist';
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('store-drawer-open');
        drawer.focus();
        loadData();
    };

    const close = () => {
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('store-drawer-open');
        previousFocus?.focus?.();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-store-drawer-open]');
        if (trigger) {
            event.preventDefault();
            open(trigger.dataset.storeDrawerOpen, trigger);
            return;
        }

        const quantityButton = event.target.closest('[data-drawer-quantity-change]');
        if (quantityButton) {
            event.preventDefault();
            const item = quantityButton.closest('.store-drawer__item');
            const controls = item.querySelectorAll('[data-drawer-quantity-change], [data-drawer-remove]');
            controls.forEach((control) => { control.disabled = true; });
            const quantity = Number(item.querySelector('.store-drawer__quantity-value').textContent)
                + Number(quantityButton.dataset.drawerQuantityChange);

            fetch(quantityButton.dataset.quantityUrl, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ quantity }),
            })
                .then(async (response) => {
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Could not update the quantity.');
                    await loadData();
                })
                .catch((error) => {
                    const message = document.createElement('p');
                    message.className = 'store-drawer__empty';
                    message.textContent = error.message;
                    content.replaceChildren(message);
                    controls.forEach((control) => { control.disabled = false; });
                });
            return;
        }

        const removeButton = event.target.closest('[data-drawer-remove]');
        if (removeButton) {
            event.preventDefault();
            removeButton.disabled = true;
            const isCartItem = removeButton.dataset.drawerRemove === 'cart';
            const headers = {
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            };
            const options = {
                method: isCartItem ? 'PUT' : 'DELETE',
                credentials: 'same-origin',
                headers,
            };
            if (isCartItem) {
                headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify({ quantity: 0 });
            }
            fetch(removeButton.dataset.removeUrl, options)
                .then(async (response) => {
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Could not remove this item.');
                    await loadData();
                })
                .catch((error) => {
                    const message = document.createElement('p');
                    message.className = 'store-drawer__empty';
                    message.textContent = error.message;
                    content.replaceChildren(message);
                    removeButton.disabled = false;
                });
            return;
        }

        if (event.target === backdrop || event.target.closest('[data-store-drawer-close]')) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && backdrop.classList.contains('is-open')) close();
    });
    closeButton.addEventListener('click', close);
    loadData();
});
