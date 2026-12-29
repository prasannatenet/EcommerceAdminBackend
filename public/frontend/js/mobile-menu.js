document.addEventListener("DOMContentLoaded", () => {
    let modal;
    let previousFocus;

    const closeMenu = () => {
        if (!modal) return;
        modal.remove();
        modal = null;
        document.body.classList.remove("mobile-menu-modal-open");
        previousFocus?.focus();
    };

    document.querySelectorAll(".mobile-menu-toggle").forEach((toggle) => {
        toggle.addEventListener("click", async () => {
            if (modal) return;
            previousFocus = toggle;
            modal = document.createElement("div");
            modal.className = "mobile-menu-modal";
            modal.setAttribute("role", "dialog");
            modal.setAttribute("aria-modal", "true");
            modal.setAttribute("aria-label", "Site menu");
            modal.innerHTML = '<div class="mobile-menu-modal__panel"></div>';
            modal.addEventListener("click", (event) => {
                if (event.target === modal || event.target.closest(".mobile-menu-close")) closeMenu();
            });
            document.body.append(modal);
            document.body.classList.add("mobile-menu-modal-open");
            requestAnimationFrame(() => modal?.classList.add("is-open"));

            try {
                const menuTemplate = document.querySelector("#mobile-menu-template");
                const menu = menuTemplate?.content.firstElementChild.cloneNode(true);
                const panel = modal?.querySelector(".mobile-menu-modal__panel");
                const sourceNavigation = document.querySelector(".main-header .header-navigation .navigation-menu");
                const navigationSlot = menu?.querySelector(".mobile-header-navigation-slot");
                if (!menu || !panel || !sourceNavigation || !navigationSlot) throw new Error("Mobile menu template or header navigation was not found");
                panel.replaceChildren(menu);

                const navigation = sourceNavigation.cloneNode(true);
                navigation.querySelectorAll(":scope > .nav-link").forEach((link) => {
                    if (link.textContent.trim().startsWith("Jewellery Sets")) link.remove();
                });
                const headerNavigation = document.createElement("div");
                headerNavigation.className = "header-navigation";
                headerNavigation.append(navigation);
                navigationSlot.append(headerNavigation);

                navigation.querySelectorAll(".mega-menu-trigger").forEach((trigger) => {
                    trigger.addEventListener("click", () => {
                        const item = trigger.closest(".has-mega-menu");
                        const shouldOpen = !item.classList.contains("is-open");
                        navigation.querySelectorAll(".has-mega-menu").forEach((otherItem) => {
                            otherItem.classList.remove("is-open");
                            otherItem.querySelector(".mega-menu-trigger")?.setAttribute("aria-expanded", "false");
                        });
                        if (shouldOpen) {
                            item.classList.add("is-open");
                            trigger.setAttribute("aria-expanded", "true");
                        }
                    });
                });
            } catch (error) {
                const panel = modal?.querySelector(".mobile-menu-modal__panel");
                if (panel) panel.innerHTML = '<div class="mobile-menu-load-error">Menu could not be opened. Please try again.</div>';
                console.error(error);
            }
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeMenu();
    });

    const closeButton = document.querySelector(".mobile-menu-close");
    closeButton?.addEventListener("click", () => {
        if (window.parent !== window) window.parent.postMessage("close-mobile-menu", "*");
        else window.location.href = "/";
    });
});
