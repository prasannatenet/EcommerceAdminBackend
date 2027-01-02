document.addEventListener("DOMContentLoaded", () => {
    const menuButtons = document.querySelectorAll("[data-account-tab]");
    const panels = document.querySelectorAll("[data-account-panel]");
    const toast = document.querySelector(".account-toast");

    const showToast = (text, isError = false) => {
        if (!toast) return;
        toast.textContent = text;
        toast.classList.toggle("is-error", isError);
        toast.classList.add("is-visible");
        window.clearTimeout(showToast.timer);
        showToast.timer = window.setTimeout(() => toast.classList.remove("is-visible"), 3000);
    };

    const activateTab = (tabName) => {
        menuButtons.forEach((button) => {
            const active = button.dataset.accountTab === tabName;
            button.classList.toggle("is-active", active);
            button.setAttribute("aria-current", active ? "page" : "false");
        });
        panels.forEach((panel) => {
            const active = panel.dataset.accountPanel === tabName;
            panel.classList.toggle("is-active", active);
            panel.hidden = !active;
        });
    };

    menuButtons.forEach((button) => button.addEventListener("click", () => activateTab(button.dataset.accountTab)));
    const requestedTab = new URLSearchParams(window.location.search).get("tab");
    if (requestedTab && [...menuButtons].some((button) => button.dataset.accountTab === requestedTab)) {
        activateTab(requestedTab);
    }
    document.querySelectorAll("[data-go-tab]").forEach((button) => {
        button.addEventListener("click", () => {
            activateTab(button.dataset.goTab);
            document.querySelector(".account-content")?.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });

    const orderFilter = document.querySelector("[data-order-filter]");
    const orderRows = [...document.querySelectorAll(".account-all-orders [data-order-status]")];
    const orderCount = document.querySelector("[data-order-count]");
    orderFilter?.addEventListener("change", () => {
        const filter = orderFilter.value;
        let visibleCount = 0;
        orderRows.forEach((row) => {
            const status = row.dataset.orderStatus;
            const visible = filter === "all"
                || (filter === "delivered" && status === "delivered")
                || (filter === "cancelled" && status === "cancelled")
                || (filter === "progress" && !["delivered", "cancelled"].includes(status));
            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });
        if (orderCount) orderCount.textContent = `${visibleCount} ${visibleCount === 1 ? "order" : "orders"}`;
    });

    const profileForm = document.querySelector("#account-profile-form");
    profileForm?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const submitButton = profileForm.querySelector('[type="submit"]');
        submitButton.disabled = true;
        try {
            const response = await fetch(profileForm.action, {
                method: "PATCH",
                credentials: "same-origin",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "",
                },
                body: JSON.stringify(Object.fromEntries(new FormData(profileForm).entries())),
            });
            const result = await response.json();
            if (!response.ok) {
                const validationMessage = Object.values(result.errors || {}).flat()[0];
                throw new Error(validationMessage || result.message || "Could not save your profile.");
            }
            showToast("Your profile has been saved.");
            window.setTimeout(() => window.location.reload(), 700);
        } catch (error) {
            showToast(error.message || "Could not save your profile.", true);
        } finally {
            submitButton.disabled = false;
        }
    });
});
