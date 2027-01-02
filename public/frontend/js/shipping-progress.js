document.addEventListener('DOMContentLoaded', () => {
    const progress = document.querySelector('[data-shipping-progress]');
    if (!progress) return;

    const track = progress.querySelector('[data-shipping-progress-track]');
    const fill = progress.querySelector('.shipping-progress__fill');
    const status = progress.querySelector('[data-shipping-progress-message]');
    const deliveryMilestone = progress.querySelector('[data-delivery-milestone]');
    const progressTarget = Number(progress.dataset.progressTarget) || 0;
    const deliveryThreshold = Number(progress.dataset.deliveryThreshold) || 0;
    const shippingCharge = Number(progress.dataset.shippingCharge) || 0;
    const deliveryMessage = progress.dataset.deliveryMessage || '';
    const couponCount = Number(progress.dataset.couponCount) || 0;
    const currency = (amount) => new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 2,
    }).format(Number(amount) || 0);

    document.addEventListener('vasuh:cart-updated', (event) => {
        const cartSubtotal = Math.max(0, Number(event.detail?.subtotal) || 0);
        const progressPercent = progressTarget > 0
            ? Math.min(100, Math.round((cartSubtotal / progressTarget) * 1000) / 10)
            : 0;

        progress.dataset.cartSubtotal = String(cartSubtotal);
        fill.style.width = `${progressPercent}%`;
        track.setAttribute('aria-valuemax', String(Math.max(1, progressTarget)));
        track.setAttribute('aria-valuenow', String(Math.min(cartSubtotal, progressTarget)));
        deliveryMilestone.classList.toggle(
            'is-reached',
            deliveryThreshold > 0 ? cartSubtotal >= deliveryThreshold : shippingCharge <= 0,
        );

        progress.querySelectorAll('[data-coupon-threshold]').forEach((icon) => {
            const milestone = icon.closest('.shipping-progress__milestone');
            milestone?.classList.toggle('is-reached', cartSubtotal >= Number(icon.dataset.couponThreshold || 0));
        });

        let cartMessage;
        if (progressTarget > 0 && cartSubtotal < progressTarget) {
            cartMessage = `Cart: ${currency(cartSubtotal)}. Add ${currency(progressTarget - cartSubtotal)} more to reach the next milestone.`;
        } else if (progressTarget > 0) {
            cartMessage = 'All delivery and coupon spending milestones are reached.';
        } else {
            cartMessage = `Cart total: ${currency(cartSubtotal)}.`;
        }

        const couponMessage = couponCount > 0
            ? `${couponCount} coupon${couponCount === 1 ? '' : 's'} available at checkout.`
            : '';
        status.textContent = [`${deliveryMessage}.`, cartMessage, couponMessage].filter(Boolean).join(' ');
    });
});
