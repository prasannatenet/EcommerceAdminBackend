(() => {
  const themePalettes = {
    teal: {
      label: "Teal (default)",
      variables: {
        "--color-primary": "#088178",
        "--color-primary-dark": "#056d6e",
        "--color-primary-darker": "#04535c",
        "--color-primary-light": "#5ed9ba",
        "--color-primary-lighter": "#caf8e4",
        "--color-primary-alpha-16": "#00ab5529",
      },
    },
    blue: {
      label: "Ocean blue",
      variables: {
        "--color-primary": "#2563eb",
        "--color-primary-dark": "#1d4ed8",
        "--color-primary-darker": "#1e3a8a",
        "--color-primary-light": "#93c5fd",
        "--color-primary-lighter": "#dbeafe",
        "--color-primary-alpha-16": "#2563eb29",
      },
    },
    violet: {
      label: "Violet",
      variables: {
        "--color-primary": "#7c3aed",
        "--color-primary-dark": "#6d28d9",
        "--color-primary-darker": "#4c1d95",
        "--color-primary-light": "#c4b5fd",
        "--color-primary-lighter": "#ede9fe",
        "--color-primary-alpha-16": "#7c3aed29",
      },
    },
    rose: {
      label: "Rose",
      variables: {
        "--color-primary": "#e11d48",
        "--color-primary-dark": "#be123c",
        "--color-primary-darker": "#881337",
        "--color-primary-light": "#fda4af",
        "--color-primary-lighter": "#ffe4e6",
        "--color-primary-alpha-16": "#e11d4829",
      },
    },
    amber: {
      label: "Amber",
      variables: {
        "--color-primary": "#b45309",
        "--color-primary-dark": "#92400e",
        "--color-primary-darker": "#78350f",
        "--color-primary-light": "#fcd34d",
        "--color-primary-lighter": "#fef3c7",
        "--color-primary-alpha-16": "#b4530929",
      },
    },
  };
  const themeStorageKey = "sellzy-dashboard-theme";
  let savedTheme = null;
  try {
    savedTheme = window.localStorage.getItem(themeStorageKey);
  } catch (error) {
    console.error("Unable to read the saved dashboard theme.", error);
  }
  let activeTheme = Object.prototype.hasOwnProperty.call(
    themePalettes,
    savedTheme,
  )
    ? savedTheme
    : "teal";
  const applyTheme = (themeId) => {
    Object.entries(themePalettes[themeId].variables).forEach(
      ([property, value]) => {
        document.documentElement.style.setProperty(property, value);
      },
    );
  };
  applyTheme(activeTheme);

  const sidebar = document.querySelector("aside");
  const content = sidebar?.parentElement?.querySelector(":scope > .admin-content-shell");
  const header = document.querySelector("header");

  if (!sidebar || !content || !header) {
    return;
  }

  let toastTimer;
  const showToast = (message) => {
    let toast = document.querySelector("[data-dashboard-toast]");
    if (!toast) {
      toast = document.createElement("div");
      toast.dataset.dashboardToast = "";
      toast.setAttribute("role", "status");
      toast.style.cssText =
        "position:fixed;right:1rem;bottom:1rem;z-index:2000;max-width: min(28rem, calc(100vw - 2rem));padding:.75rem 1rem;border-radius:.75rem;background:#1f2937;color:#fff;box-shadow:0 10px 25px #0003;font:500 14px/1.5 system-ui,sans-serif";
      document.body.appendChild(toast);
    }

    toast.textContent = message;
    toast.hidden = false;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      toast.hidden = true;
    }, 3500);
  };
  window.showDashboardToast = showToast;

  document.querySelectorAll("[data-server-toast]").forEach((toast) => {
    const dismissToast = () => {
      toast.style.transition = "opacity .2s ease, transform .2s ease";
      toast.style.opacity = "0";
      toast.style.transform = "translateY(-.5rem)";
      window.setTimeout(() => toast.remove(), 220);
    };

    toast.querySelector("button")?.addEventListener("click", dismissToast);
    window.setTimeout(dismissToast, 4500);
  });

  const navButtons = sidebar.querySelectorAll("button");
  const desktopCollapseButton = navButtons[0];
  const mobileCloseButton = navButtons[1];
  const mobileToggleButton = header.querySelector(":scope > div > button");
  const mobileOverlay = document.createElement("button");

  mobileOverlay.type = "button";
  mobileOverlay.setAttribute("aria-label", "Close navigation");
  mobileOverlay.style.cssText =
    "position:fixed;inset:0;z-index:40;border:0;background:#0006;display:none";
  document.body.appendChild(mobileOverlay);

  const setMobileSidebarOpen = (open) => {
    const isDesktop = window.matchMedia("(min-width: 1280px)").matches;
    if (isDesktop) {
      return;
    }

    sidebar.classList.toggle("-translate-x-full", !open);
    mobileOverlay.style.display = open ? "block" : "none";
    document.body.style.overflow = open ? "hidden" : "";
    if (mobileToggleButton) {
      mobileToggleButton.setAttribute("aria-expanded", String(open));
    }
  };

  if (mobileToggleButton) {
    mobileToggleButton.setAttribute("aria-label", "Open navigation");
    mobileToggleButton.setAttribute("aria-expanded", "false");
    mobileToggleButton.addEventListener("click", () =>
      setMobileSidebarOpen(true),
    );
  }
  if (mobileCloseButton) {
    mobileCloseButton.setAttribute("aria-label", "Close navigation");
    mobileCloseButton.addEventListener("click", () =>
      setMobileSidebarOpen(false),
    );
  }
  mobileOverlay.addEventListener("click", () => setMobileSidebarOpen(false));
  sidebar.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      setMobileSidebarOpen(false);
    }
  });
  window.addEventListener("resize", () => {
    if (window.matchMedia("(min-width: 1280px)").matches) {
      mobileOverlay.style.display = "none";
      document.body.style.overflow = "";
      sidebar.classList.remove("-translate-x-full");
    }
  });

  if (desktopCollapseButton) {
    desktopCollapseButton.setAttribute("aria-label", "Collapse navigation");
    desktopCollapseButton.setAttribute("aria-expanded", "true");
    desktopCollapseButton.addEventListener("click", () => {
      const collapsed = sidebar.classList.toggle("dashboard-sidebar-collapsed");
      sidebar.style.width = collapsed ? "5rem" : "";
      content.style.marginLeft = collapsed ? "5rem" : "17.5rem";
      desktopCollapseButton.setAttribute("aria-expanded", String(!collapsed));
      desktopCollapseButton.setAttribute(
        "aria-label",
        collapsed ? "Expand navigation" : "Collapse navigation",
      );

      sidebar
        .querySelectorAll(
          "span.font-medium.text-sm, .text-xs.font-medium.tracking-wider",
        )
        .forEach((label) => {
          label.style.display = collapsed ? "none" : "";
        });
      sidebar.querySelectorAll("a").forEach((link) => {
        link.style.justifyContent = collapsed ? "center" : "";
        link.style.paddingLeft = collapsed ? ".75rem" : "";
        link.style.paddingRight = collapsed ? ".75rem" : "";
      });
      sidebar.querySelectorAll("button.w-full").forEach((button) => {
        button.style.justifyContent = collapsed ? "center" : "";
      });
      sidebar.querySelectorAll(".grid.transition-all").forEach((submenu) => {
        submenu.style.display = collapsed ? "none" : "";
      });

      const logoLinks = sidebar.firstElementChild.querySelectorAll("a");
      if (logoLinks.length > 1) {
        logoLinks[0].style.visibility = collapsed ? "hidden" : "";
        logoLinks[1].style.visibility = collapsed ? "visible" : "";
      }
    });
  }

  sidebar.querySelectorAll("button").forEach((button) => {
    const submenu = button.nextElementSibling;
    if (!submenu || !submenu.classList.contains("grid")) {
      return;
    }

    const currentPath = window.location.pathname;
    const isCurrentSection = Array.from(submenu.querySelectorAll("a[href]")).some(
      (link) => {
        const linkPath = new URL(link.href, window.location.href).pathname;

        return currentPath === linkPath || currentPath.startsWith(`${linkPath}/`);
      },
    );
    button.setAttribute("aria-expanded", String(isCurrentSection));
    button.classList.toggle("admin-sidebar-section-active", isCurrentSection);
    submenu.style.gridTemplateRows = isCurrentSection ? "1fr" : "0fr";
    submenu.style.opacity = isCurrentSection ? "1" : "0";
    submenu.style.marginTop = isCurrentSection ? ".25rem" : "0";
    const initialArrow = button.querySelector("svg:last-child");
    if (initialArrow && isCurrentSection) {
      initialArrow.style.transform = "rotate(90deg)";
    }
    button.addEventListener("click", () => {
      const expanded = button.getAttribute("aria-expanded") !== "true";
      button.setAttribute("aria-expanded", String(expanded));
      button.classList.toggle("admin-sidebar-section-active", expanded);
      submenu.style.gridTemplateRows = expanded ? "1fr" : "0fr";
      submenu.style.opacity = expanded ? "1" : "0";
      submenu.style.marginTop = expanded ? ".25rem" : "0";
      const arrow = button.querySelector("svg:last-child");
      if (arrow) {
        arrow.style.transform = expanded ? "rotate(90deg)" : "";
      }
    });

    const track = submenu.querySelector(".admin-sidebar-track");
    if (track) {
      const fill = track.querySelector(".admin-sidebar-track-fill");
      const links = Array.from(submenu.querySelectorAll("a[href]"));
      const activeLink =
        links.find(
          (link) =>
            new URL(link.href, window.location.href).pathname === currentPath,
        ) ||
        links
          .filter((link) => {
            const linkPath = new URL(link.href, window.location.href).pathname;

            return currentPath.startsWith(`${linkPath}/`);
          })
          .sort(
            (firstLink, secondLink) =>
              new URL(secondLink.href, window.location.href).pathname.length -
              new URL(firstLink.href, window.location.href).pathname.length,
          )[0];

      links.forEach((link) => {
        let marker = link.querySelector(".admin-sidebar-marker");
        if (!marker) {
          marker = document.createElement("span");
          marker.className = "admin-sidebar-marker";
          marker.setAttribute("aria-hidden", "true");
          link.prepend(marker);
        }
        link.classList.toggle("admin-sidebar-link-active", link === activeLink);
        if (link === activeLink) {
          link.setAttribute("aria-current", "page");
        } else {
          link.removeAttribute("aria-current");
        }
      });

      if (activeLink && fill) {
        const sectionName = button.querySelector("span.font-medium.text-sm")?.textContent.trim() || "submenu";
        const storageKey = `sellzy-admin-sidebar-previous-link:${sectionName.toLowerCase().replace(/\s+/g, "-")}`;
        let previousPath = null;
        try {
          previousPath = window.sessionStorage.getItem(storageKey);
          window.sessionStorage.removeItem(storageKey);
        } catch (error) {
          console.error("Unable to restore the previous sidebar position.", error);
        }

        const previousLink = links.find(
          (link) => new URL(link.href, window.location.href).pathname === previousPath,
        );
        const getFillHeight = (link) => {
          const trackBounds = track.getBoundingClientRect();
          const linkBounds = link.getBoundingClientRect();
          const markerCenter = linkBounds.top + linkBounds.height / 2;
          return Math.max(0, Math.min(trackBounds.height, markerCenter - trackBounds.top));
        };
        const updateFill = () => {
          fill.style.height = `${getFillHeight(activeLink)}px`;
        };
        let hasAnimated = false;
        const animateFromPreviousLink = () => {
          if (hasAnimated) {
            return;
          }
          hasAnimated = true;

          if (
            previousLink &&
            previousLink !== activeLink &&
            !window.matchMedia("(prefers-reduced-motion: reduce)").matches
          ) {
            fill.style.transition = "none";
            fill.style.height = `${getFillHeight(previousLink)}px`;
            fill.getBoundingClientRect();
            window.requestAnimationFrame(() => {
              fill.style.transition = "";
              updateFill();
            });
            return;
          }

          updateFill();
        };

        links.forEach((link) => {
          link.addEventListener("click", () => {
            const destination = new URL(link.href, window.location.href).pathname;
            if (destination !== currentPath) {
              try {
                window.sessionStorage.setItem(storageKey, currentPath);
              } catch (error) {
                console.error("Unable to save the sidebar position.", error);
              }
            }
          });
        });

        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
          window.requestAnimationFrame(animateFromPreviousLink);
        }
        submenu.addEventListener("transitionend", (event) => {
          if (event.target === submenu && event.propertyName === "grid-template-rows") {
            animateFromPreviousLink();
          }
        });
        window.setTimeout(animateFromPreviousLink, 350);
        window.addEventListener("resize", updateFill);
      }
    }
  });

  const searchTrigger = header.querySelector('input[placeholder="Search..."][readonly]');
  if (searchTrigger) {
    const dialog = document.createElement("dialog");
    dialog.setAttribute("aria-label", "Search dashboard pages");
    dialog.style.cssText =
      "position:fixed;top:12vh;width:min(36rem,calc(100% - 2rem));max-height:76vh;margin:0 auto;padding:1.25rem;border:0;border-radius:1rem;box-shadow:0 20px 60px #0004;color:#17212b";
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) {
        dialog.close();
      }
    });
    dialog.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        event.preventDefault();
        dialog.close();
      }
    });

    const title = document.createElement("h2");
    title.textContent = "Search dashboard";
    title.style.cssText =
      "margin:0 0 .75rem;font:700 1.125rem/1.5 system-ui,sans-serif";
    const searchBox = document.createElement("input");
    searchBox.type = "search";
    searchBox.placeholder = "Search pages...";
    searchBox.setAttribute("aria-label", "Search pages");
    searchBox.style.cssText =
      "box-sizing:border-box;width:100%;padding:.75rem 1rem;border:1px solid #d1d5db;border-radius:.75rem;font:400 1rem system-ui,sans-serif";
    const results = document.createElement("div");
    results.setAttribute("role", "list");
    results.style.cssText =
      "display:grid;gap:.25rem;max-height:55vh;overflow:auto;margin-top:.75rem";

    const pages = Array.from(sidebar.querySelectorAll("a[href]"))
      .map((link) => ({
        href: link.getAttribute("href"),
        label: link.textContent.replace(/\s+/g, " ").trim(),
      }))
      .filter((page) => page.href && page.label);

    const renderResults = () => {
      const query = searchBox.value.trim().toLowerCase();
      results.replaceChildren();
      const matches = pages.filter((page) =>
        page.label.toLowerCase().includes(query),
      );

      if (!matches.length) {
        const empty = document.createElement("p");
        empty.textContent = "No matching dashboard pages.";
        empty.style.cssText =
          "margin:.75rem 0;color:#6b7280;font:400 .9rem system-ui,sans-serif";
        results.appendChild(empty);
        return;
      }

      matches.forEach((page) => {
        const result = document.createElement("a");
        result.href = page.href;
        result.textContent = page.label;
        result.setAttribute("role", "listitem");
        result.style.cssText =
          "padding:.65rem .75rem;border-radius:.5rem;color:#17212b;text-decoration:none;font:500 .9rem system-ui,sans-serif";
        result.addEventListener("mouseenter", () => {
          result.style.background = "#f3f4f6";
        });
        result.addEventListener("mouseleave", () => {
          result.style.background = "";
        });
        results.appendChild(result);
      });
    };

    searchBox.addEventListener("input", renderResults);
    searchBox.addEventListener("keydown", (event) => {
      if (event.key === "Enter") {
        const firstResult = results.querySelector("a[href]");
        if (firstResult) {
          window.location.assign(firstResult.href);
        }
      }
    });
    dialog.append(title, searchBox, results);
    document.body.appendChild(dialog);
    searchTrigger.setAttribute("aria-haspopup", "dialog");
    searchTrigger.addEventListener("click", () => {
      renderResults();
      dialog.showModal();
      searchBox.focus();
    });
  }

  header
    .querySelectorAll('button[aria-haspopup="menu"]')
    .forEach((button) => {
      const container = button.parentElement;
      let panel;

      button.addEventListener("click", () => {
        const wasOpen = button.getAttribute("aria-expanded") === "true";
        header
          .querySelectorAll("[data-dashboard-menu]")
          .forEach((menu) => menu.remove());
        header
          .querySelectorAll('button[aria-haspopup="menu"]')
          .forEach((menuButton) => {
            menuButton.setAttribute("aria-expanded", "false");
          });
        if (wasOpen) {
          panel = null;
          return;
        }

        panel = document.createElement("div");
        panel.dataset.dashboardMenu = "";
        panel.style.cssText =
          "position:absolute;right:0;top:calc(100% + .5rem);z-index:100;min-width:15rem;padding:.9rem;border:1px solid #e5e7eb;border-radius:.75rem;background:#fff;box-shadow:0 12px 30px #0002;color:#17212b;font:400 .875rem/1.5 system-ui,sans-serif";
        container.appendChild(panel);
        button.setAttribute("aria-expanded", "true");

        if (button.dataset.dashboardMenuType === "notifications") {
          panel.textContent =
            "Live notification data is not connected in this static demo.";
        } else {
          panel.setAttribute("role", "menu");
          const sidebarLinks = Array.from(sidebar.querySelectorAll("a[href]"));
          const findSidebarHref = (label) =>
            sidebarLinks.find(
              (item) =>
                item.textContent.replace(/\s+/g, " ").trim().toLowerCase() ===
                label,
            )?.href;
          const dashboardHref = findSidebarHref("dashboard");
          const logoutHref = document.querySelector(
            'meta[name="admin-logout-url"]',
          )?.content;
          const csrfToken = document.querySelector(
            'meta[name="csrf-token"]',
          )?.content;
          const profileItems = [
            {
              label: "Profile",
              icon: "M20 21a8 8 0 0 0-16 0M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z",
              message: "A profile page is not included in this static copy.",
            },
            {
              label: "Dashboard",
              icon: "M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z",
              href: dashboardHref,
            },
            {
              label: "Settings",
              icon: "M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8ZM12 2v3m0 14v3m10-10h-3M5 12H2m17.07-7.07-2.12 2.12M7.05 16.95l-2.12 2.12m14.14 0-2.12-2.12M7.05 7.05 4.93 4.93",
              href: findSidebarHref("general settings"),
            },
            {
              label: "Logout",
              icon: "M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6",
              href: null,
            },
          ];

          profileItems.forEach((item) => {
            if (item.label === "Logout") {
              const separator = document.createElement("div");
              separator.setAttribute("role", "separator");
              separator.style.cssText =
                "height:1px;margin:.35rem 0;background:#e5e7eb";
              panel.appendChild(separator);
            }

            const menuItem = document.createElement(item.href ? "a" : "button");
            if (item.href) {
              menuItem.href = item.href;
            } else {
              menuItem.type = "button";
            }
            menuItem.setAttribute("role", "menuitem");
            menuItem.style.cssText =
              "display:flex;align-items:center;gap:.65rem;width:100%;padding:.55rem .5rem;border:0;border-radius:.4rem;background:transparent;color:#637381;text-align:left;text-decoration:none;font:400 .875rem/1.4 system-ui,sans-serif;cursor:pointer";

            const icon = document.createElementNS(
              "http://www.w3.org/2000/svg",
              "svg",
            );
            icon.setAttribute("viewBox", "0 0 24 24");
            icon.setAttribute("width", "17");
            icon.setAttribute("height", "17");
            icon.setAttribute("fill", "none");
            icon.setAttribute("stroke", "currentColor");
            icon.setAttribute("stroke-width", "1.7");
            icon.setAttribute("stroke-linecap", "round");
            icon.setAttribute("stroke-linejoin", "round");
            icon.setAttribute("aria-hidden", "true");
            const path = document.createElementNS(
              "http://www.w3.org/2000/svg",
              "path",
            );
            path.setAttribute("d", item.icon);
            icon.appendChild(path);

            const label = document.createElement("span");
            label.textContent = item.label;
            menuItem.append(icon, label);
            menuItem.addEventListener("mouseenter", () => {
              menuItem.style.background = "#f3f4f6";
            });
            menuItem.addEventListener("mouseleave", () => {
              menuItem.style.background = "transparent";
            });

            if (item.message) {
              menuItem.addEventListener("click", () => {
                panel.remove();
                button.setAttribute("aria-expanded", "false");
                showToast(item.message);
              });
            } else if (item.label === "Logout" && logoutHref && csrfToken) {
              menuItem.addEventListener("click", () => {
                const form = document.createElement("form");
                form.method = "POST";
                form.action = logoutHref;

                const token = document.createElement("input");
                token.type = "hidden";
                token.name = "_token";
                token.value = csrfToken;
                form.appendChild(token);
                document.body.appendChild(form);
                form.submit();
              });
            } else if (!item.href) {
              menuItem.disabled = true;
              menuItem.style.opacity = ".55";
              menuItem.style.cursor = "not-allowed";
            }
            panel.appendChild(menuItem);
          });
        }
      });
    });

  document.addEventListener("click", (event) => {
    header.querySelectorAll("[data-dashboard-menu]").forEach((menu) => {
      if (!menu.parentElement.contains(event.target)) {
        menu.remove();
        menu.parentElement
          .querySelector('button[aria-haspopup="menu"]')
          ?.setAttribute("aria-expanded", "false");
      }
    });
  });

  document.querySelectorAll("main tbody tr").forEach((row) => {
    const cancelButton = Array.from(row.querySelectorAll("button")).find(
      (button) => button.textContent.trim() === "Cancel",
    );
    if (!cancelButton) {
      return;
    }

    cancelButton.addEventListener("click", () => {
      const status = row.cells[5] && row.cells[5].querySelector("span");
      if (status) {
        status.textContent = "Cancelled";
        status.classList.remove("bg-warning-alpha-16", "text-warning-dark");
        status.classList.add("bg-error-alpha-16", "text-error-dark");
      }
      cancelButton.textContent = "Cancelled";
      cancelButton.disabled = true;
      showToast(
        "Order marked cancelled locally. This demo does not save changes.",
      );
    });
  });

  const deleteDialog = document.createElement("dialog");
  deleteDialog.setAttribute("aria-labelledby", "delete-confirmation-title");
  deleteDialog.setAttribute("aria-describedby", "delete-confirmation-message");
  deleteDialog.style.cssText =
    "width:min(28rem,calc(100% - 2rem));margin:auto;padding:1.5rem;border:1px solid #e5e7eb;border-radius:1rem;background:#fff;color:#212b36;box-shadow:0 20px 60px #0003;font:400 1rem/1.5 system-ui,sans-serif";

  const deleteIcon = document.createElement("div");
  deleteIcon.setAttribute("aria-hidden", "true");
  deleteIcon.textContent = "!";
  deleteIcon.style.cssText =
    "display:grid;place-items:center;width:2.5rem;height:2.5rem;margin-bottom:.9rem;border-radius:9999px;background:#fef2f2;color:#dc2626;font-weight:700";
  const deleteTitle = document.createElement("h2");
  deleteTitle.id = "delete-confirmation-title";
  deleteTitle.textContent = "Confirm delete";
  deleteTitle.style.cssText =
    "margin:0 0 .5rem;font:700 1.125rem/1.5 system-ui,sans-serif";
  const deleteMessage = document.createElement("p");
  deleteMessage.id = "delete-confirmation-message";
  deleteMessage.style.cssText = "margin:0;color:#637381";
  const deleteActions = document.createElement("div");
  deleteActions.style.cssText =
    "display:flex;justify-content:flex-end;gap:.5rem;margin-top:1.5rem";
  const cancelDeleteButton = document.createElement("button");
  cancelDeleteButton.type = "button";
  cancelDeleteButton.textContent = "Cancel";
  cancelDeleteButton.style.cssText =
    "padding:.6rem 1rem;border:1px solid #dfe3e8;border-radius:.5rem;background:#fff;color:#212b36;font:600 .875rem system-ui,sans-serif;cursor:pointer";
  const confirmDeleteButton = document.createElement("button");
  confirmDeleteButton.type = "button";
  confirmDeleteButton.textContent = "Delete";
  confirmDeleteButton.style.cssText =
    "padding:.6rem 1rem;border:1px solid #dc2626;border-radius:.5rem;background:#dc2626;color:#fff;font:600 .875rem system-ui,sans-serif;cursor:pointer";
  deleteActions.append(cancelDeleteButton, confirmDeleteButton);
  deleteDialog.append(deleteIcon, deleteTitle, deleteMessage, deleteActions);
  document.body.appendChild(deleteDialog);

  let pendingDelete = null;
  const closeDeleteDialog = () => {
    if (deleteDialog.open) {
      deleteDialog.close();
    }
  };
  cancelDeleteButton.addEventListener("click", closeDeleteDialog);
  deleteDialog.addEventListener("click", (event) => {
    if (event.target === deleteDialog) {
      closeDeleteDialog();
    }
  });
  confirmDeleteButton.addEventListener("click", () => {
    if (!pendingDelete) {
      return;
    }

    const { form, submitter } = pendingDelete;
    pendingDelete = null;
    closeDeleteDialog();
    form.dataset.deleteConfirmed = "true";
    if (submitter && submitter.form === form) {
      form.requestSubmit(submitter);
    } else {
      form.requestSubmit();
    }
  });
  deleteDialog.addEventListener("close", () => {
    pendingDelete = null;
  });

  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
      return;
    }

    const methodOverride = form.querySelector('input[name="_method"]')?.value;
    if ((methodOverride ?? form.method).toUpperCase() !== "DELETE") {
      return;
    }

    if (form.dataset.deleteConfirmed === "true") {
      delete form.dataset.deleteConfirmed;
      return;
    }

    event.preventDefault();
    const submitter = event.submitter;
    const buttonLabel = submitter?.getAttribute("aria-label") ?? "this item";
    const itemLabel = buttonLabel.replace(/^delete\s*/i, "");
    pendingDelete = { form, submitter };
    deleteMessage.textContent =
      form.dataset.deleteMessage ||
      `Are you sure you want to delete ${itemLabel}? This action cannot be undone.`;
    deleteDialog.showModal();
  }, true);

  document.querySelectorAll("main button").forEach((button) => {
    if (button.textContent.trim() === "Order Now") {
      button.addEventListener("click", () => {
        showToast(
          "No inventory API is connected; no order request was placed.",
        );
      });
    }
  });

  const svgElement = (name, attributes, text) => {
    const element = document.createElementNS(
      "http://www.w3.org/2000/svg",
      name,
    );
    Object.entries(attributes || {}).forEach(([key, value]) => {
      element.setAttribute(key, value);
    });
    if (text) {
      element.textContent = text;
    }
    return element;
  };

  const topbarActions = header.lastElementChild;
  if (topbarActions) {
    const themePicker = document.createElement("div");
    themePicker.dataset.themePicker = "";
    themePicker.style.position = "relative";

    const themeButton = document.createElement("button");
    themeButton.type = "button";
    themeButton.className =
      "size-9 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors focus:outline-none";
    themeButton.setAttribute("aria-label", "Change theme color");
    themeButton.setAttribute("aria-haspopup", "dialog");
    themeButton.setAttribute("aria-expanded", "false");
    themeButton.setAttribute("aria-controls", "dashboard-theme-picker");
    themeButton.title = "Change theme color";
    const paletteIcon = svgElement("svg", {
      viewBox: "0 0 24 24",
      fill: "none",
      class: "size-5 text-light-primary-text",
      "aria-hidden": "true",
    });
    paletteIcon.append(
      svgElement("path", {
        d: "M12 3a9 9 0 1 0 0 18h1.2a2.3 2.3 0 0 0 1.6-3.9 1.7 1.7 0 0 1 1.2-2.9H18a3 3 0 0 0 3-3 9 9 0 0 0-9-8.2Z",
        stroke: "currentColor",
        "stroke-width": "1.7",
        "stroke-linecap": "round",
        "stroke-linejoin": "round",
      }),
      ...[
        ["8", "9", "#ef4444"],
        ["12", "7", "#eab308"],
        ["16", "9", "#22c55e"],
        ["8", "13", "#3b82f6"],
      ].map(([cx, cy, fill]) =>
        svgElement("circle", { cx, cy, r: "1.1", fill }),
      ),
    );
    themeButton.appendChild(paletteIcon);

    const themePanel = document.createElement("div");
    themePanel.id = "dashboard-theme-picker";
    themePanel.hidden = true;
    themePanel.setAttribute("role", "dialog");
    themePanel.setAttribute("aria-label", "Choose dashboard theme color");
    themePanel.style.cssText =
      "position:absolute;right:0;top:calc(100% + .5rem);z-index:110;min-width:13rem;padding:.75rem;border:1px solid #e5e7eb;border-radius:.75rem;background:#fff;box-shadow:0 12px 30px #0002;color:#17212b;font:400 .875rem/1.5 system-ui,sans-serif";

    const themeHeading = document.createElement("strong");
    themeHeading.textContent = "Theme color";
    themeHeading.style.cssText = "display:block;margin:0 0 .5rem";
    const themeOptions = document.createElement("div");
    themeOptions.style.cssText = "display:grid;gap:.35rem";
    const optionButtons = [];

    const updateThemeOptions = () => {
      optionButtons.forEach((option) => {
        const selected = option.dataset.themeOption === activeTheme;
        const color = themePalettes[activeTheme].variables["--color-primary"];
        option.setAttribute("aria-pressed", String(selected));
        option.style.borderColor = selected ? color : "#e5e7eb";
        option.style.boxShadow = selected ? `0 0 0 1px ${color}` : "none";
      });
    };

    Object.entries(themePalettes).forEach(([themeId, palette]) => {
      const option = document.createElement("button");
      option.type = "button";
      option.dataset.themeOption = themeId;
      option.setAttribute("aria-label", `${palette.label} theme`);
      option.style.cssText =
        "display:flex;align-items:center;gap:.6rem;width:100%;padding:.45rem .55rem;border:1px solid #e5e7eb;border-radius:.5rem;background:#fff;color:#17212b;cursor:pointer;text-align:left;font:500 .875rem/1.4 system-ui,sans-serif";

      const swatch = document.createElement("span");
      swatch.setAttribute("aria-hidden", "true");
      swatch.style.cssText = `width:1rem;height:1rem;flex:none;border-radius:9999px;background:${palette.variables["--color-primary-darker"]}`;
      const label = document.createElement("span");
      label.textContent = palette.label;
      option.append(swatch, label);
      option.addEventListener("click", () => {
        activeTheme = themeId;
        applyTheme(activeTheme);
        updateThemeOptions();
        themePanel.hidden = true;
        themeButton.setAttribute("aria-expanded", "false");
        try {
          window.localStorage.setItem(themeStorageKey, activeTheme);
        } catch (error) {
          console.error("Unable to save the dashboard theme.", error);
          showToast(
            "Theme changed, but the browser could not save your preference.",
          );
        }
      });
      optionButtons.push(option);
      themeOptions.appendChild(option);
    });

    themePanel.append(themeHeading, themeOptions);
    const setThemePanelOpen = (open) => {
      themePanel.hidden = !open;
      themeButton.setAttribute("aria-expanded", String(open));
    };
    themeButton.addEventListener("click", () => {
      header
        .querySelectorAll("[data-dashboard-menu]")
        .forEach((menu) => menu.remove());
      setThemePanelOpen(themePanel.hidden);
    });
    themePanel.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        setThemePanelOpen(false);
        themeButton.focus();
      }
    });
    document.addEventListener("click", (event) => {
      if (!themePicker.contains(event.target)) {
        setThemePanelOpen(false);
      }
    });
    themePicker.append(themeButton, themePanel);
    topbarActions.insertBefore(themePicker, topbarActions.children[1] || null);
    updateThemeOptions();
  }

})();
