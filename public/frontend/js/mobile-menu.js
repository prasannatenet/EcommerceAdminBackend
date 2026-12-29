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
            modal.innerHTML = '<div class="mobile-menu-modal__panel"><p class="mobile-menu-loading">Loading menu…</p></div>';
            modal.addEventListener("click", (event) => {
                if (event.target === modal || event.target.closest(".mobile-menu-close")) closeMenu();
            });
            document.body.append(modal);
            document.body.classList.add("mobile-menu-modal-open");
            requestAnimationFrame(() => modal?.classList.add("is-open"));

            try {
                const response = await fetch("mobile-menu.html", { cache: "no-store" });
                if (!response.ok) throw new Error(`Menu request failed: ${response.status}`);
                const page = new DOMParser().parseFromString(await response.text(), "text/html");
                const menu = page.querySelector(".mobile-menu-shell");
                const panel = modal?.querySelector(".mobile-menu-modal__panel");
                if (!menu || !panel) throw new Error("Menu content was not found in mobile-menu.html");
                panel.replaceChildren(menu);

                const indexResponse = await fetch("index.html", { cache: "no-store" });
                if (!indexResponse.ok) throw new Error(`Header navigation request failed: ${indexResponse.status}`);
                const indexPage = new DOMParser().parseFromString(await indexResponse.text(), "text/html");
                const sourceNavigation = indexPage.querySelector(".header-navigation .navigation-menu");
                const navigationSlot = menu.querySelector(".mobile-header-navigation-slot");
                if (!sourceNavigation || !navigationSlot) throw new Error("Header navigation slot or source was not found");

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
                if (panel) panel.innerHTML = '<div class="mobile-menu-load-error">Menu load nahi hua. Page ko local server se open karke dobara try karein.</div>';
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
        else window.location.href = "index.html";
    });
});
