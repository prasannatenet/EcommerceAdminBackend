document.addEventListener('DOMContentLoaded', () => {
    const template = document.querySelector('#mobile-menu-template');
    const sourceNavigation = document.querySelector('.main-header .navigation-menu');
    let modal = null;
    let previousFocus = null;

    const closeMenu = (restoreFocus = true) => {
        if (!modal) return;
        modal.remove();
        modal = null;
        document.body.classList.remove('mobile-menu-modal-open');
        if (restoreFocus) previousFocus?.focus();
        previousFocus = null;
    };

    document.querySelectorAll('.mobile-menu-toggle').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            if (modal || !template || !sourceNavigation) return;

            previousFocus = toggle;
            const menu = template.content.firstElementChild.cloneNode(true);
            const navigation = sourceNavigation.cloneNode(true);
            const navigationSlot = menu.querySelector('.mobile-header-navigation-slot');
            const navigationWrapper = document.createElement('div');
            navigationWrapper.className = 'header-navigation';
            navigationWrapper.append(navigation);
            navigationSlot.append(navigationWrapper);

            navigation.querySelectorAll('.mega-menu-trigger').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    const item = trigger.closest('.has-mega-menu');
                    const shouldOpen = !item.classList.contains('is-open');
                    navigation.querySelectorAll('.has-mega-menu').forEach((otherItem) => {
                        otherItem.classList.remove('is-open');
                        otherItem.querySelector('.mega-menu-trigger')?.setAttribute('aria-expanded', 'false');
                    });
                    if (shouldOpen) {
                        item.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                    }
                });
            });

            modal = document.createElement('div');
            modal.id = 'mobile-menu-dialog';
            modal.className = 'mobile-menu-modal';
            modal.setAttribute('role', 'dialog');
            modal.setAttribute('aria-modal', 'true');
            modal.setAttribute('aria-label', 'Site menu');
            const panel = document.createElement('div');
            panel.className = 'mobile-menu-modal__panel';
            panel.append(menu);
            modal.append(panel);
            modal.addEventListener('click', (event) => {
                if (event.target.closest('[data-open-auth]')) {
                    queueMicrotask(() => closeMenu(false));
                } else if (event.target === modal || event.target.closest('.mobile-menu-close')) {
                    closeMenu();
                }
            });
            document.body.append(modal);
            document.body.classList.add('mobile-menu-modal-open');
            requestAnimationFrame(() => modal?.classList.add('is-open'));
            menu.querySelector('.mobile-menu-close')?.focus();
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });
});
