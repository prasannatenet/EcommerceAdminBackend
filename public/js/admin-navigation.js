(() => {
  if (window.adminMainNavigationReady) {
    return;
  }
  window.adminMainNavigationReady = true;

  const sidebar = document.querySelector("aside");
  if (!sidebar) {
    return;
  }

  let navigationSequence = 0;
  let loadingTimer;

  document.head.querySelectorAll('link[rel="stylesheet"][href]').forEach((link) => {
    const pathname = new URL(link.href, window.location.href).pathname;
    if (pathname === "/css/styles.css") {
      link.dataset.adminGlobalStylesheet = "true";
    } else {
      link.dataset.adminPageStylesheet = "true";
    }
  });

  const resolveActiveLink = (links, path) =>
    links.find((link) => new URL(link.href, window.location.href).pathname === path) ||
    links
      .filter((link) => path.startsWith(`${new URL(link.href, window.location.href).pathname}/`))
      .sort(
        (firstLink, secondLink) =>
          new URL(secondLink.href, window.location.href).pathname.length -
          new URL(firstLink.href, window.location.href).pathname.length,
      )[0];

  const updateSidebar = (path) => {
    const sidebarLinks = Array.from(sidebar.querySelectorAll("a[href]"));
    const activePath = path === "/admin/abandoned-cart"
      ? "/admin/orders/abandoned-cart"
      : path;
    const standaloneLinks = Array.from(
      sidebar.querySelectorAll("a[data-admin-sidebar-active][href]"),
    );
    const activeStandaloneLink = resolveActiveLink(standaloneLinks, activePath);

    standaloneLinks.forEach((link) => {
      const isActive = link === activeStandaloneLink;
      link.classList.toggle("bg-primary-lighter", isActive);
      link.classList.toggle("text-primary", isActive);
      link.classList.toggle("text-white", !isActive);
      link.classList.toggle("hover:bg-white/5", !isActive);
      if (isActive) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });

    const dashboardLink = sidebarLinks.find(
      (link) => link.textContent.trim() === "Dashboard" &&
        new URL(link.href, window.location.href).pathname === path,
    );

    sidebarLinks.forEach((link) => {
      if (link.textContent.trim() === "Dashboard") {
        const isActive = link === dashboardLink;
        link.classList.toggle("bg-primary-lighter", isActive);
        link.classList.toggle("text-primary", isActive);
        link.classList.toggle("text-white", !isActive);
        link.classList.toggle("hover:bg-white/5", !isActive);
        if (isActive) {
          link.setAttribute("aria-current", "page");
        } else {
          link.removeAttribute("aria-current");
        }
      }
    });

    sidebar.querySelectorAll("button").forEach((button) => {
      const submenu = button.nextElementSibling;
      if (!submenu || !submenu.classList.contains("grid")) {
        return;
      }

      const links = Array.from(submenu.querySelectorAll("a[href]"));
      const activeLink = resolveActiveLink(links, activePath);
      const isSellerSection = button.textContent.trim().startsWith("Sellers");
      const isExpanded = !isSellerSection && Boolean(activeLink);
      button.setAttribute("aria-expanded", String(isExpanded));
      button.classList.toggle("admin-sidebar-section-active", isExpanded);
      button.classList.toggle("bg-primary-lighter", isExpanded);
      button.classList.toggle("text-primary", isExpanded);
      button.classList.toggle("text-white", !isExpanded);
      button.classList.toggle("hover:bg-white/5", !isExpanded);
      submenu.style.gridTemplateRows = isExpanded ? "1fr" : "0fr";
      submenu.style.opacity = isExpanded ? "1" : "0";
      submenu.style.marginTop = isExpanded ? ".25rem" : "0";

      const arrow = button.querySelector("svg:last-child");
      if (arrow) {
        arrow.style.transform = isExpanded ? "rotate(90deg)" : "";
      }

      links.forEach((link) => {
        const isActive = link === activeLink;
        let marker = link.querySelector(".admin-sidebar-marker");
        if (!marker) {
          marker = document.createElement("span");
          marker.className = "admin-sidebar-marker";
          marker.setAttribute("aria-hidden", "true");
          link.prepend(marker);
        }
        link.classList.toggle("admin-sidebar-link-active", isActive);
        link.classList.toggle("text-primary-light", isActive);
        link.classList.toggle("font-semibold", isActive);
        link.classList.toggle("text-white", !isActive);
        link.classList.toggle("hover:text-primary-light", !isActive);
        if (isActive) {
          link.setAttribute("aria-current", "page");
        } else {
          link.removeAttribute("aria-current");
        }
      });

      const track = submenu.querySelector(".admin-sidebar-track");
      const fill = track && track.querySelector(".admin-sidebar-track-fill");
      if (track && fill) {
        const updateFill = () => {
          if (!activeLink) {
            fill.style.height = "0px";
            return;
          }

          const trackBounds = track.getBoundingClientRect();
          const linkBounds = activeLink.getBoundingClientRect();
          const markerCenter = linkBounds.top + linkBounds.height / 2;
          fill.style.height = `${Math.max(0, Math.min(trackBounds.height, markerCenter - trackBounds.top))}px`;
        };
        window.requestAnimationFrame(updateFill);
      }
    });
  };

  const clearSavedSidebarPositions = () => {
    sidebar.querySelectorAll("button").forEach((button) => {
      const sectionName = button.querySelector("span.font-medium.text-sm")?.textContent.trim() || "submenu";
      const key = `sellzy-admin-sidebar-previous-link:${sectionName.toLowerCase().replace(/\s+/g, "-")}`;
      try {
        window.sessionStorage.removeItem(key);
      } catch (error) {
        console.error("Unable to clear the sidebar position.", error);
      }
    });
  };

  const loadPageStylesheets = async (nextDocument, baseUrl, sequence) => {
    const currentLinks = Array.from(document.head.querySelectorAll('link[data-admin-page-stylesheet="true"]'));
    const nextStylesheetUrls = Array.from(nextDocument.head.querySelectorAll('link[rel="stylesheet"][href]'))
      .map((link) => new URL(link.getAttribute("href"), baseUrl));
    const globalStylesheetUrl = nextStylesheetUrls.find((url) => url.pathname === "/css/styles.css");
    const stylesheetUrls = nextStylesheetUrls
      .filter((url) => url.pathname !== "/css/styles.css")
      .map((url) => url.href);

    if (globalStylesheetUrl) {
      const refreshedUrl = new URL(globalStylesheetUrl);
      refreshedUrl.searchParams.set("admin-navigation", String(sequence));
      const refreshedLink = document.createElement("link");
      refreshedLink.rel = "stylesheet";
      refreshedLink.href = refreshedUrl.href;
      refreshedLink.dataset.adminGlobalStylesheet = "true";

      const loaded = await new Promise((resolve) => {
        refreshedLink.onload = () => resolve(true);
        refreshedLink.onerror = () => resolve(false);
        document.head.appendChild(refreshedLink);
      });

      if (loaded && sequence === navigationSequence) {
        document.head.querySelectorAll('link[data-admin-global-stylesheet="true"]').forEach((link) => {
          if (link !== refreshedLink) {
            link.remove();
          }
        });
      } else {
        refreshedLink.remove();
      }
    }

    await Promise.all(stylesheetUrls.filter((url) => !currentLinks.some((link) => link.href === url)).map((url) => new Promise((resolve) => {
      const pageLink = document.createElement("link");
      pageLink.rel = "stylesheet";
      pageLink.href = url;
      pageLink.dataset.adminPageStylesheet = "true";
      pageLink.onload = resolve;
      pageLink.onerror = resolve;
      document.head.appendChild(pageLink);
    })));

    if (sequence !== navigationSequence) {
      return;
    }

    currentLinks.filter((link) => !stylesheetUrls.includes(link.href)).forEach((link) => link.remove());
  };

  const loadPageScripts = async (nextDocument, baseUrl) => {
    document.querySelectorAll("script[src]").forEach((script) => {
      const scriptPath = new URL(script.src, window.location.href).pathname;
      if (
        scriptPath.startsWith("/js/") &&
        scriptPath !== "/js/app.js" &&
        scriptPath !== "/js/admin-navigation.js"
      ) {
        script.remove();
      }
    });

    for (const sourceScript of nextDocument.querySelectorAll("script[src]")) {
      const scriptUrl = new URL(sourceScript.getAttribute("src"), baseUrl);
      const scriptPath = scriptUrl.pathname;
      if (
        scriptPath.startsWith("/js/") &&
        scriptPath !== "/js/app.js" &&
        scriptPath !== "/js/admin-navigation.js"
      ) {
        const pageScript = document.createElement("script");
        pageScript.src = scriptUrl.href;
        pageScript.async = false;
        await new Promise((resolve) => {
          pageScript.onload = resolve;
          pageScript.onerror = resolve;
          document.body.appendChild(pageScript);
        });
      }
    }

    nextDocument.querySelectorAll("script:not([src])").forEach((sourceScript) => {
      if (!sourceScript.textContent.trim()) {
        return;
      }

      const pageScript = document.createElement("script");
      pageScript.textContent = sourceScript.textContent;
      document.body.appendChild(pageScript);
      pageScript.remove();
    });
  };

  const replaceMain = async (url, { pushHistory = true, method = "GET", body = null } = {}) => {
    const sequence = ++navigationSequence;
    window.clearTimeout(loadingTimer);
    document.body.classList.remove("admin-page-loading");
    const currentMain = document.querySelector("main");
    if (!currentMain) {
      window.location.assign(url);
      return;
    }

    currentMain.setAttribute("aria-busy", "true");
    loadingTimer = window.setTimeout(() => {
      if (sequence === navigationSequence) {
        document.body.classList.add("admin-page-loading");
      }
    }, 160);

    try {
      const response = await window.fetch(url, {
        method,
        body,
        headers: { "X-Requested-With": "XMLHttpRequest", Accept: "text/html" },
        credentials: "same-origin",
      });
      if (sequence !== navigationSequence) {
        return;
      }
      const responseUrl = new URL(response.url, window.location.href);
      const html = await response.text();
      if (sequence !== navigationSequence) {
        return;
      }
      const nextDocument = new DOMParser().parseFromString(html, "text/html");
      const nextMain = nextDocument.querySelector("main");
      const nextToast = nextDocument.querySelector("[data-server-toast]");
      const nextPageStyles = Array.from(
        nextDocument.head.querySelectorAll("style[data-admin-page-style]"),
      );

      if (!response.ok || !nextMain || responseUrl.origin !== window.location.origin) {
        window.location.assign(response.url || url);
        return;
      }

      const previousPath = window.location.pathname;
      await loadPageStylesheets(nextDocument, responseUrl, sequence);
      if (sequence !== navigationSequence) {
        return;
      }
      nextMain.classList.add("admin-page-entering");
      currentMain.replaceWith(nextMain);
      nextMain.scrollTop = 0;
      window.scrollTo({ top: 0, behavior: "auto" });
      window.clearTimeout(loadingTimer);
      document.body.classList.remove("admin-page-loading");
      nextMain.getBoundingClientRect();
      window.requestAnimationFrame(() => {
        nextMain.classList.remove("admin-page-entering");
      });
      document.dispatchEvent(new CustomEvent("admin:main-updated", { detail: { path: responseUrl.pathname } }));
      document.title = nextDocument.title;
      document.head
        .querySelectorAll("style[data-admin-page-style]")
        .forEach((style) => style.remove());
      nextPageStyles.forEach((style) => {
        document.head.appendChild(style.cloneNode(true));
      });
      ["csrf-token", "admin-logout-url"].forEach((name) => {
        const incomingMeta = nextDocument.querySelector(`meta[name="${name}"]`);
        const currentMeta = document.querySelector(`meta[name="${name}"]`);
        if (incomingMeta && currentMeta) {
          currentMeta.content = incomingMeta.content;
        }
      });

      if (pushHistory) {
        if (responseUrl.pathname === previousPath && responseUrl.search === window.location.search) {
          window.history.replaceState({}, "", responseUrl.href);
        } else {
          window.history.pushState({}, "", responseUrl.href);
        }
      }

      const toastMessage = nextToast?.querySelector("[data-toast-message]")?.textContent.trim();
      if (toastMessage) {
        window.showDashboardToast?.(toastMessage);
      }

      clearSavedSidebarPositions();
      updateSidebar(responseUrl.pathname);
      await loadPageScripts(nextDocument, responseUrl);
      if (sequence !== navigationSequence) {
        return;
      }
    } catch (error) {
      if (sequence !== navigationSequence) {
        return;
      }
      window.clearTimeout(loadingTimer);
      document.body.classList.remove("admin-page-loading");
      console.error("Admin page navigation failed.", error);
      window.location.assign(url);
    }
  };

  document.addEventListener("click", (event) => {
    const link = event.target.closest("a[href]");
    if (
      !link || event.defaultPrevented || event.button !== 0 || event.metaKey ||
      event.ctrlKey || event.shiftKey || event.altKey || link.target || link.hasAttribute("download")
    ) {
      return;
    }

    const url = new URL(link.href, window.location.href);
    if (
      url.origin !== window.location.origin ||
      !(url.pathname === "/admin" || url.pathname.startsWith("/admin/")) ||
      (url.pathname === window.location.pathname && url.search === window.location.search && url.hash)
    ) {
      return;
    }

    event.preventDefault();
    replaceMain(url.href);
  });

  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
      return;
    }
    const url = new URL(form.action, window.location.href);
    if (
      url.origin !== window.location.origin ||
      !(url.pathname.startsWith("/admin/products") || url.pathname.startsWith("/admin/categories") || url.pathname.startsWith("/admin/catalog") || url.pathname.startsWith("/admin/combos"))
    ) {
      return;
    }

    event.preventDefault();
    const method = form.method.toUpperCase();
    if (method === "GET") {
      const query = new URLSearchParams(new FormData(form));
      url.search = query.toString();
      replaceMain(url.href);
      return;
    }

    replaceMain(url.href, { method, body: new FormData(form) });
  });

  window.addEventListener("popstate", () => replaceMain(window.location.href, { pushHistory: false }));
})();
