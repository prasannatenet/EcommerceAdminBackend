(function () {
    "use strict";

    function debounce(fn, delay) {
        let timer = null;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    function parseHtmlNodes(html) {
        const template = document.createElement("template");
        template.innerHTML = html.trim();
        return Array.from(template.content.children);
    }

    /* ==========================================
       1. DEFERRED HOMEPAGE SECTIONS
    ========================================== */
    function initDeferredSections() {
        const sections = document.querySelectorAll("[data-deferred-section]");
        if (!sections.length) return;

        const loadSection = async (el) => {
            if (el.dataset.deferredLoaded === "true" || el.dataset.deferredLoading === "true") {
                return;
            }
            const url = el.dataset.deferredUrl;
            const type = el.dataset.deferredSection;
            if (!url) return;

            el.dataset.deferredLoading = "true";
            el.setAttribute("aria-busy", "true");

            try {
                const response = await fetch(url, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();

                if (type === "categories" && typeof data.html === "string") {
                    el.innerHTML = data.html;
                    if (typeof window.initCategoryShowcaseSwiper === "function") {
                        window.initCategoryShowcaseSwiper(el);
                    }
                } else if (type === "latest-products" && typeof data.html === "string") {
                    const wrapper = el.querySelector("[data-deferred-target]");
                    if (wrapper) {
                        el.querySelector("[data-deferred-skeleton]")?.remove();
                        wrapper.innerHTML = data.html;
                        if (typeof window.initVasuhProductCards === "function") {
                            window.initVasuhProductCards(el);
                        }
                    }
                } else if (type === "reels") {
                    window.shopReelsProducts = Array.isArray(data.products) ? data.products : [];
                    if (data.has_reels) {
                        el.querySelector("[data-deferred-skeleton]")?.remove();
                        el.hidden = false;
                        document.dispatchEvent(new CustomEvent("vasuh:reels-loaded"));
                    } else {
                        el.hidden = true;
                    }
                }

                el.dataset.deferredLoaded = "true";
                el.setAttribute("aria-busy", "false");
            } catch (error) {
                el.dataset.deferredLoading = "false";
                el.setAttribute("aria-busy", "false");
                const skeleton = el.querySelector("[data-deferred-skeleton]");
                const skeletonParent = skeleton?.parentElement;
                const retrySkeleton = skeleton?.cloneNode(true);
                skeleton?.remove();

                const errorMessage = document.createElement("div");
                errorMessage.className = "home-deferred-error";
                errorMessage.setAttribute("role", "status");
                const message = document.createElement("p");
                message.textContent = "This section could not load. Please try again.";
                const retryButton = document.createElement("button");
                retryButton.type = "button";
                retryButton.textContent = "Retry";
                retryButton.addEventListener("click", () => {
                    errorMessage.remove();
                    if (skeletonParent && retrySkeleton) skeletonParent.prepend(retrySkeleton);
                    loadSection(el);
                });
                errorMessage.append(message, retryButton);
                el.appendChild(errorMessage);
            }
        };

        if (!("IntersectionObserver" in window)) {
            sections.forEach(loadSection);
            return;
        }

        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    obs.unobserve(entry.target);
                    loadSection(entry.target);
                });
            },
            { rootMargin: "400px 0px" }
        );

        sections.forEach((section) => observer.observe(section));
    }

    /* ==========================================
       2. INFINITE SCROLL, AJAX PAGINATION & FILTERS
    ========================================== */
    function initProductListings() {
        const container = document.querySelector("[data-infinite-listing]");
        if (!container) return;

        const grid = container.querySelector("[data-infinite-grid]");
        const sentinel = container.querySelector("[data-infinite-sentinel]");
        const loader = container.querySelector("[data-infinite-loader]");
        const statusEl = container.querySelector("[data-infinite-status]");
        const summaryEl = container.querySelector("[data-results-summary]");
        const totalEl = container.querySelector("[data-results-total]");
        const paginationSlot = container.querySelector("[data-pagination-slot]");
        const filterForm = document.querySelector("[data-ajax-filter-form]");

        if (!grid) return;

        const seenIds = new Set();
        let nextPageUrl = container.dataset.nextPageUrl || "";
        let hasMore = container.dataset.hasMore === "true";
        let inFlight = false;
        let activeAbortController = null;
        let sentinelObserver = null;

        function syncSeenIdsFromDom() {
            seenIds.clear();
            grid.querySelectorAll("[data-product-id]").forEach((card) => {
                if (card.dataset.productId) {
                    seenIds.add(String(card.dataset.productId));
                }
            });
        }

        function setLoading(isLoading) {
            inFlight = isLoading;
            if (loader) loader.hidden = !isLoading;
        }

        function showError(retryCallback) {
            if (!statusEl) return;
            statusEl.hidden = false;
            statusEl.innerHTML =
                '<span>Unable to load more products. </span><button type="button" class="shop-all__retry-btn" style="text-decoration:underline;background:none;border:0;color:inherit;font:inherit;cursor:pointer;font-weight:600;">Try again</button>';
            const retryBtn = statusEl.querySelector(".shop-all__retry-btn");
            if (retryBtn) {
                retryBtn.addEventListener(
                    "click",
                    () => {
                        statusEl.hidden = true;
                        retryCallback();
                    },
                    { once: true }
                );
            }
        }

        function updateSummary(data, appendedMode) {
            if (totalEl && typeof data.total === "number") {
                const label = data.total === 1 ? "piece" : "pieces";
                totalEl.innerHTML = `<strong>${data.total}</strong> ${label} found`;
            }
            if (summaryEl && typeof data.total === "number") {
                if (data.total === 0) {
                    summaryEl.textContent = "Showing 0–0 of 0";
                } else if (appendedMode) {
                    const first = summaryEl.dataset.firstItem || data.first_item || 1;
                    summaryEl.textContent = `Showing ${first}–${data.last_item} of ${data.total}`;
                } else {
                    summaryEl.dataset.firstItem = String(data.first_item || 1);
                    summaryEl.textContent = `Showing ${data.first_item}–${data.last_item} of ${data.total}`;
                }
            }
        }

        function updateSentinelState() {
            if (!sentinel) return;
            sentinel.hidden = !hasMore;
            if (statusEl && !hasMore && seenIds.size > 0) {
                statusEl.hidden = false;
                statusEl.textContent = "You have reached the end of the collection.";
            }
        }

        async function fetchListing(url, { append = false, pushState = false } = {}) {
            if (!url) return;
            if (append && (inFlight || !hasMore)) return;

            if (!append && activeAbortController) {
                activeAbortController.abort();
            }

            activeAbortController = new AbortController();
            setLoading(true);
            if (statusEl) statusEl.hidden = true;

            try {
                const response = await fetch(url, {
                    signal: activeAbortController.signal,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();

                if (append) {
                    const nodes = parseHtmlNodes(data.html || "");
                    nodes.forEach((node) => {
                        const pid = node.dataset?.productId;
                        if (pid && seenIds.has(String(pid))) {
                            return;
                        }
                        if (pid) seenIds.add(String(pid));
                        grid.appendChild(node);
                    });
                } else {
                    grid.innerHTML = data.html || "";
                    syncSeenIdsFromDom();
                    if (pushState && window.history && window.history.pushState) {
                        window.history.pushState({ url }, "", url);
                    }
                    if (paginationSlot && typeof data.pagination_html === "string") {
                        paginationSlot.innerHTML = data.pagination_html;
                    }
                }

                nextPageUrl = data.next_page_url || "";
                hasMore = Boolean(data.has_more && nextPageUrl);
                container.dataset.nextPageUrl = nextPageUrl;
                container.dataset.hasMore = hasMore ? "true" : "false";

                updateSummary(data, append);
                updateSentinelState();

                if (typeof window.initVasuhProductCards === "function") {
                    window.initVasuhProductCards(grid);
                }
            } catch (error) {
                if (error.name === "AbortError") return;
                showError(() => fetchListing(url, { append, pushState }));
            } finally {
                setLoading(false);
            }
        }

        syncSeenIdsFromDom();
        updateSentinelState();

        // Infinite scroll observer
        if (sentinel && "IntersectionObserver" in window) {
            sentinelObserver = new IntersectionObserver(
                (entries) => {
                    if (!entries.some((e) => e.isIntersecting)) return;
                    if (!hasMore || inFlight || !nextPageUrl) return;
                    fetchListing(nextPageUrl, { append: true, pushState: false });
                },
                { rootMargin: "350px 0px" }
            );
            sentinelObserver.observe(sentinel);
        }

        // AJAX pagination click handler
        if (paginationSlot) {
            paginationSlot.addEventListener("click", (event) => {
                const link = event.target.closest("a[href]");
                if (!link) return;
                event.preventDefault();
                fetchListing(link.href, { append: false, pushState: true });
                container.scrollIntoView({ behavior: "smooth", block: "start" });
            });
        }

        // AJAX filter/sort/search form handler
        if (filterForm) {
            const buildFilterUrl = () => {
                const formData = new FormData(filterForm);
                const params = new URLSearchParams();
                for (const [key, value] of formData.entries()) {
                    const trimmed = String(value).trim();
                    if (trimmed !== "") {
                        params.set(key, trimmed);
                    }
                }
                const base = filterForm.getAttribute("action") || window.location.pathname;
                const query = params.toString();
                return query ? `${base}?${query}` : base;
            };

            filterForm.addEventListener("submit", (event) => {
                event.preventDefault();
                fetchListing(buildFilterUrl(), { append: false, pushState: true });
            });

            filterForm.querySelectorAll("select, input[type='checkbox']").forEach((field) => {
                field.addEventListener("change", () => {
                    fetchListing(buildFilterUrl(), { append: false, pushState: true });
                });
            });

            const searchInput = filterForm.querySelector("input[type='search']");
            if (searchInput) {
                searchInput.addEventListener(
                    "input",
                    debounce(() => {
                        fetchListing(buildFilterUrl(), { append: false, pushState: true });
                    }, 350)
                );
            }
        }

        // Browser back/forward navigation support
        window.addEventListener("popstate", () => {
            fetchListing(window.location.href, { append: false, pushState: false });
        });
    }

    /* ==========================================
       3. PRODUCT DETAIL AJAX REVIEWS
    ========================================== */
    function initProductReviewsLoader() {
        const button = document.querySelector("[data-reviews-load-more]");
        const list = document.querySelector("[data-reviews-list]");
        if (!button || !list) return;

        let loading = false;

        button.addEventListener("click", async () => {
            const nextUrl = button.dataset.nextUrl;
            if (!nextUrl || loading) return;

            loading = true;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = "Loading...";

            try {
                const response = await fetch(nextUrl, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json",
                    },
                });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();

                if (typeof data.html === "string") {
                    parseHtmlNodes(data.html).forEach((node) => list.appendChild(node));
                }

                if (data.has_more && data.next_page_url) {
                    button.dataset.nextUrl = data.next_page_url;
                    button.disabled = false;
                    button.textContent = originalText;
                } else {
                    button.closest(".customer-reviews__load-more")?.remove();
                }
            } catch (error) {
                button.disabled = false;
                button.textContent = originalText;
            } finally {
                loading = false;
            }
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        initDeferredSections();
        initProductListings();
        initProductReviewsLoader();
    });
})();
