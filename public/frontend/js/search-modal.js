document.addEventListener("DOMContentLoaded", () => {
    const openButton = document.querySelector(".mobile-search-toggle");
    const modal = document.querySelector("#mobileSearchModal");
    const closeButton = modal?.querySelector(".mobile-search-close");
    const searchInput = modal?.querySelector("#mobileSearchInput");
    const searchForm = modal?.querySelector(".mobile-search-form");

    if (!openButton || !modal) return;

    const closeSearch = () => {
        modal.classList.remove("is-open");
        modal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("mobile-search-modal-open");
        openButton.focus();
    };

    openButton.addEventListener("click", () => {
        modal.classList.add("is-open");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("mobile-search-modal-open");
        window.setTimeout(() => searchInput?.focus(), 100);
    });

    closeButton?.addEventListener("click", closeSearch);
    modal.addEventListener("click", (event) => {
        if (event.target === modal) closeSearch();
    });

    modal.querySelectorAll(".mobile-search-terms button").forEach((term) => {
        term.addEventListener("click", () => {
            if (searchInput) searchInput.value = term.textContent.trim();
            searchInput?.focus();
        });
    });

    searchForm?.addEventListener("submit", (event) => {
        event.preventDefault();
        const query = searchInput?.value.trim();
        if (query) window.location.href = `https://vasuhjewels.com/search?q=${encodeURIComponent(query)}`;
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && modal.classList.contains("is-open")) closeSearch();
    });
});
