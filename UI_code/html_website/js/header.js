

// MENU---------------------------------------------------

document.addEventListener("DOMContentLoaded", () => {
    const headerScrollWrap = document.querySelector(".header-scroll-wrap");
    if (headerScrollWrap) {
        const spacer = document.createElement("div");
        spacer.className = "header-main-spacer";
        headerScrollWrap.before(spacer);

        let previousScrollY = window.scrollY;
        let headerThreshold = headerScrollWrap.offsetTop + headerScrollWrap.offsetHeight;
        const updateScrollHeader = () => {
            const currentScrollY = window.scrollY;

            if (currentScrollY <= headerThreshold) {
                headerScrollWrap.classList.remove("is-fixed", "is-hidden");
                spacer.classList.remove("is-active");
            } else {
                spacer.style.height = `${headerScrollWrap.offsetHeight}px`;
                spacer.classList.add("is-active");
                headerScrollWrap.classList.add("is-fixed");

                if (currentScrollY < previousScrollY) {
                    headerScrollWrap.classList.remove("is-hidden");
                } else if (currentScrollY > previousScrollY) {
                    headerScrollWrap.classList.add("is-hidden");
                }
            }

            previousScrollY = currentScrollY;
        };

        window.addEventListener("scroll", updateScrollHeader, { passive: true });
        window.addEventListener("resize", () => {
            if (!headerScrollWrap.classList.contains("is-fixed")) {
                headerThreshold = headerScrollWrap.offsetTop + headerScrollWrap.offsetHeight;
            }
            if (spacer.classList.contains("is-active")) {
                spacer.style.height = `${headerScrollWrap.offsetHeight}px`;
            }
        });
    }

    const menuItems = document.querySelectorAll(".has-mega-menu");
    menuItems.forEach((item) => {
        const trigger = item.querySelector(".mega-menu-trigger");
        if (!trigger) return;
        trigger.addEventListener("click", (event) => {
            event.preventDefault();
            const isOpen = item.classList.contains("is-open");
            menuItems.forEach((menu) => {
                menu.classList.remove("is-open");
                const button = menu.querySelector(".mega-menu-trigger");
                if (button) {
                    button.setAttribute("aria-expanded", "false");
                }
            });
            if (!isOpen) {
                item.classList.add("is-open");
                trigger.setAttribute("aria-expanded", "true");
            }
        });
    });

    // Close on outside click
    document.addEventListener("click", (event) => {
        if (!event.target.closest(".has-mega-menu")) {
            menuItems.forEach((item) => {
                item.classList.remove("is-open");
                const trigger = item.querySelector(".mega-menu-trigger");
                if (trigger) {
                    trigger.setAttribute("aria-expanded", "false");
                }
            });
        }
    });

    // Close on Escape
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            menuItems.forEach((item) => {
                item.classList.remove("is-open");
                const trigger = item.querySelector(".mega-menu-trigger");
                if (trigger) {
                    trigger.setAttribute("aria-expanded", "false");
                }
            });
        }
    });
});
