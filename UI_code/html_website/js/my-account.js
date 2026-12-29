
document.addEventListener("DOMContentLoaded", function () {
    const menuButtons = document.querySelectorAll("[data-account-tab]");
    const panels = document.querySelectorAll("[data-account-panel]");
    const toast = document.querySelector(".account-toast");

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add("is-visible");
        window.clearTimeout(showToast.timer);
        showToast.timer = window.setTimeout(() => toast.classList.remove("is-visible"), 2600);
    }

    function activateTab(tabName) {
        menuButtons.forEach(button => {
            const active = button.dataset.accountTab === tabName;
            button.classList.toggle("is-active", active);
            button.setAttribute("aria-current", active ? "page" : "false");
        });
        panels.forEach(panel => panel.classList.toggle("is-active", panel.dataset.accountPanel === tabName));
    }

    menuButtons.forEach(button => button.addEventListener("click", () => activateTab(button.dataset.accountTab)));

    document.querySelectorAll("[data-go-tab]").forEach(button => {
        button.addEventListener("click", () => {
            activateTab(button.dataset.goTab);
            document.querySelector(".account-content")?.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });

    document.querySelectorAll("[data-static-form]").forEach(form => {
        form.addEventListener("submit", event => {
            event.preventDefault();
            showToast("Demo only — profile changes will be connected by the developer.");
        });
        form.addEventListener("reset", () => showToast("Form reset."));
    });

    document.querySelectorAll("[data-account-logout]").forEach(button => {
        button.addEventListener("click", () => showToast("Logout action will be connected by the developer."));
    });

    document.querySelectorAll(".account-add-address").forEach(button => {
        button.addEventListener("click", () => showToast("Add address form will be connected by the developer."));
    });

    document.querySelectorAll(".account-outline-button").forEach(button => {
        button.addEventListener("click", () => showToast("Order tracking/details will be connected by the developer."));
    });

    document.querySelectorAll(".account-address-actions button").forEach(button => {
        button.addEventListener("click", () => showToast("Address action will be connected by the developer."));
    });

    document.querySelectorAll(".account-wishlist-image > button").forEach(button => {
        button.addEventListener("click", () => showToast("Wishlist removal will be connected by the developer."));
    });

    document.querySelectorAll(".account-wishlist-info .account-primary-button").forEach(button => {
        button.addEventListener("click", () => showToast("Add to cart will be connected by the developer."));
    });

    // Static demo only: replace sample customer/order content with API data during integration.
});
