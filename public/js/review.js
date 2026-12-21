(() => {
  const main = document.querySelector("main");
  const table = main && main.querySelector("table");
  const tableBody = table && table.tBodies[0];
  const form = document.getElementById("review-filters-form");
  const searchInput = document.getElementById("review-search");
  const ratingSelect = document.getElementById("review-rating");
  const productSelect = document.getElementById("review-product");
  const dateFromInput = document.getElementById("review-date-from");
  const dateToInput = document.getElementById("review-date-to");
  const clearButton = document.getElementById("clear-review-filters");

  const matchingCountEl = document.getElementById("reviews-matching-count");
  const averageRatingEl = document.getElementById("reviews-average-rating");
  const withPhotosCountEl = document.getElementById("reviews-with-photos-count");

  if (
    !main ||
    !table ||
    !tableBody ||
    !form ||
    !searchInput ||
    !ratingSelect ||
    !productSelect ||
    !dateFromInput ||
    !dateToInput ||
    !clearButton ||
    !matchingCountEl ||
    !averageRatingEl ||
    !withPhotosCountEl
  ) {
    return;
  }

  const monthMap = {
    jan: "01",
    january: "01",
    feb: "02",
    february: "02",
    mar: "03",
    march: "03",
    apr: "04",
    april: "04",
    may: "05",
    jun: "06",
    june: "06",
    jul: "07",
    july: "07",
    aug: "08",
    august: "08",
    sep: "09",
    sept: "09",
    september: "09",
    oct: "10",
    october: "10",
    nov: "11",
    november: "11",
    dec: "12",
    december: "12",
  };

  /** Parse human-readable dates like "11 Sept, 2027" into "YYYY-MM-DD". */
  const parseReviewDate = (rawText) => {
    const cleaned = (rawText || "").replace(/,/g, " ").trim();
    const isoMatch = cleaned.match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (isoMatch) {
      return cleaned;
    }

    const parts = cleaned.split(/\s+/);
    if (parts.length >= 3) {
      const day = parts[0].padStart(2, "0");
      const month = monthMap[parts[1].toLowerCase()];
      const year = parts[2];
      if (/^\d{2}$/.test(day) && month && /^\d{4}$/.test(year)) {
        return `${year}-${month}-${day}`;
      }
    }
    return "";
  };

  /** Compute numeric star rating (supports half stars via opacity-50). */
  const parseRowRating = (ratingCell) => {
    if (!ratingCell) {
      return 0;
    }
    const stars = Array.from(ratingCell.querySelectorAll("svg"));
    if (!stars.length) {
      return 0;
    }
    return stars.reduce((total, star) => {
      if (star.classList.contains("text-warning")) {
        return total + 1;
      }
      if (star.classList.contains("opacity-50")) {
        return total + 0.5;
      }
      return total;
    }, 0);
  };

  const emptyRow = document.createElement("tr");
  emptyRow.dataset.emptyState = "true";
  const emptyCell = document.createElement("td");
  emptyCell.colSpan = 8;
  emptyCell.className =
    "px-4 py-10 text-center text-sm text-light-secondary-text";
  emptyCell.textContent = "No reviews match these filters.";
  emptyRow.appendChild(emptyCell);
  emptyRow.hidden = true;
  tableBody.appendChild(emptyRow);

  const getReviewRows = () =>
    Array.from(tableBody.rows).filter((row) => row !== emptyRow);

  const extractRowData = (row) => {
    const cells = row.cells;
    const id = (cells[1]?.textContent || "").trim();
    const product = (cells[2]?.textContent || "").replace(/\s+/g, " ").trim();
    const user = (cells[3]?.textContent || "").replace(/\s+/g, " ").trim();
    const email = (row.dataset.email || "").trim();
    const reviewText = (cells[4]?.textContent || "").replace(/\s+/g, " ").trim();
    const rating =
      row.dataset.rating !== undefined && row.dataset.rating !== ""
        ? Number(row.dataset.rating)
        : parseRowRating(cells[5]);
    const dateLabel = (cells[6]?.textContent || "").trim();
    const isoDate = row.dataset.date || parseReviewDate(dateLabel);
    const hasPhoto =
      row.dataset.hasPhoto === "true" ||
      Boolean(row.querySelector("[data-review-photo]"));

    return {
      row,
      id,
      product,
      user,
      email,
      reviewText,
      rating,
      dateLabel,
      isoDate,
      hasPhoto,
    };
  };

  const syncProductOptions = () => {
    const previousValue = productSelect.value;
    const products = Array.from(
      new Set(
        getReviewRows()
          .map((row) => extractRowData(row).product)
          .filter(Boolean),
      ),
    ).sort((a, b) => a.localeCompare(b));

    productSelect.replaceChildren();
    const allOption = document.createElement("option");
    allOption.value = "";
    allOption.textContent = "All products";
    productSelect.appendChild(allOption);

    products.forEach((productName) => {
      const option = document.createElement("option");
      option.value = productName;
      option.textContent = productName;
      productSelect.appendChild(option);
    });

    if (products.includes(previousValue)) {
      productSelect.value = previousValue;
    }
  };

  const applyFilters = () => {
    const query = searchInput.value.trim().toLowerCase();
    const ratingFilter = ratingSelect.value;
    const productFilter = productSelect.value;
    const dateFrom = dateFromInput.value;
    const dateTo = dateToInput.value;

    let matchingCount = 0;
    let ratingSum = 0;
    let withPhotosCount = 0;

    getReviewRows().forEach((row) => {
      const item = extractRowData(row);
      const matchesSearch =
        !query ||
        item.id.toLowerCase().includes(query) ||
        item.product.toLowerCase().includes(query) ||
        item.user.toLowerCase().includes(query) ||
        item.email.toLowerCase().includes(query) ||
        item.reviewText.toLowerCase().includes(query);

      const matchesRating =
        !ratingFilter || Math.floor(item.rating) === Number(ratingFilter);

      const matchesProduct = !productFilter || item.product === productFilter;

      const matchesDateFrom =
        !dateFrom || (item.isoDate && item.isoDate >= dateFrom);

      const matchesDateTo = !dateTo || (item.isoDate && item.isoDate <= dateTo);

      const isVisible =
        matchesSearch &&
        matchesRating &&
        matchesProduct &&
        matchesDateFrom &&
        matchesDateTo;

      row.hidden = !isVisible;
      if (isVisible) {
        matchingCount += 1;
        ratingSum += item.rating;
        if (item.hasPhoto) {
          withPhotosCount += 1;
        }
      }
    });

    emptyRow.hidden = matchingCount > 0;
    matchingCountEl.textContent = String(matchingCount);
    averageRatingEl.textContent =
      matchingCount > 0 ? (ratingSum / matchingCount).toFixed(1) : "0.0";
    withPhotosCountEl.textContent = String(withPhotosCount);

    syncSelectAllCheckbox();
  };

  const headerCheckbox = table.tHead?.querySelector('input[type="checkbox"]');
  const syncSelectAllCheckbox = () => {
    if (!headerCheckbox) {
      return;
    }
    const visibleCheckboxes = getReviewRows()
      .filter((row) => !row.hidden)
      .map((row) => row.querySelector('input[type="checkbox"]'))
      .filter(Boolean);
    if (!visibleCheckboxes.length) {
      headerCheckbox.checked = false;
      headerCheckbox.indeterminate = false;
      return;
    }
    const checkedCount = visibleCheckboxes.filter((cb) => cb.checked).length;
    headerCheckbox.checked = checkedCount === visibleCheckboxes.length;
    headerCheckbox.indeterminate =
      checkedCount > 0 && checkedCount < visibleCheckboxes.length;
  };

  if (headerCheckbox) {
    headerCheckbox.addEventListener("change", () => {
      getReviewRows()
        .filter((row) => !row.hidden)
        .forEach((row) => {
          const cb = row.querySelector('input[type="checkbox"]');
          if (cb) {
            cb.checked = headerCheckbox.checked;
          }
        });
      syncSelectAllCheckbox();
    });

    tableBody.addEventListener("change", (event) => {
      if (event.target.matches('input[type="checkbox"]')) {
        syncSelectAllCheckbox();
      }
    });
  }

  // Wire view & reply dialogs for existing review rows.
  const reviewDialog = document.createElement("dialog");
  reviewDialog.style.cssText =
    "width:min(30rem,calc(100% - 2rem));margin:auto;padding:1.5rem;border:1px solid var(--color-gray-300);border-radius:1rem;background:var(--color-white);color:var(--color-light-primary-text);box-shadow:0 20px 60px #0003;font:400 .9375rem/1.5 system-ui,sans-serif";
  reviewDialog.addEventListener("click", (event) => {
    if (event.target === reviewDialog) {
      reviewDialog.close();
    }
  });
  document.body.appendChild(reviewDialog);

  const openViewModal = (item) => {
    reviewDialog.replaceChildren();
    const heading = document.createElement("h2");
    heading.textContent = `Review ${item.id}`;
    heading.style.cssText = "margin:0 0 .75rem;font:700 1.125rem/1.4 system-ui";

    const details = document.createElement("div");
    details.style.cssText = "display:grid;gap:.45rem;font-size:.875rem";
    const rows = [
      ["Product", item.product],
      ["Customer", item.email ? `${item.user} (${item.email})` : item.user],
      ["Rating", `${item.rating.toFixed(1)} / 5`],
      ["Date", item.dateLabel],
      ["Review", item.reviewText],
    ];
    if (item.row.dataset.reply) {
      rows.push(["Reply", item.row.dataset.reply]);
    }
    rows.forEach(([label, value]) => {
      const line = document.createElement("p");
      line.style.margin = "0";
      const strong = document.createElement("strong");
      strong.textContent = `${label}: `;
      line.append(strong, document.createTextNode(value));
      details.appendChild(line);
    });

    const footer = document.createElement("div");
    footer.style.cssText =
      "display:flex;justify-content:flex-end;margin-top:1.25rem";
    const closeBtn = document.createElement("button");
    closeBtn.type = "button";
    closeBtn.textContent = "Close";
    closeBtn.style.cssText =
      "padding:.5rem 1rem;border:1px solid var(--color-gray-300);border-radius:.5rem;background:var(--color-white);color:var(--color-light-primary-text);font:600 .875rem system-ui;cursor:pointer";
    closeBtn.addEventListener("click", () => reviewDialog.close());
    footer.appendChild(closeBtn);

    reviewDialog.append(heading, details, footer);
    reviewDialog.showModal();
  };

  const openReplyModal = (item) => {
    reviewDialog.replaceChildren();
    const heading = document.createElement("h2");
    heading.textContent = `Reply to ${item.user} (${item.id})`;
    heading.style.cssText = "margin:0 0 .5rem;font:700 1.125rem/1.4 system-ui";

    const quote = document.createElement("p");
    quote.textContent = `"${item.reviewText}"`;
    quote.style.cssText =
      "margin:0 0 .75rem;color:var(--color-light-secondary-text);font-size:.875rem";

    const textarea = document.createElement("textarea");
    textarea.rows = 3;
    textarea.placeholder = "Write your reply...";
    textarea.value = item.row.dataset.reply || "";
    textarea.style.cssText =
      "box-sizing:border-box;width:100%;padding:.65rem .75rem;border:1px solid var(--color-gray-300);border-radius:.5rem;font:400 .875rem/1.5 system-ui;resize:vertical";

    const footer = document.createElement("div");
    footer.style.cssText =
      "display:flex;justify-content:flex-end;gap:.5rem;margin-top:1rem";

    const cancelBtn = document.createElement("button");
    cancelBtn.type = "button";
    cancelBtn.textContent = "Cancel";
    cancelBtn.style.cssText =
      "padding:.5rem .9rem;border:1px solid var(--color-gray-300);border-radius:.5rem;background:var(--color-white);color:var(--color-light-primary-text);font:600 .875rem system-ui;cursor:pointer";
    cancelBtn.addEventListener("click", () => reviewDialog.close());

    const saveBtn = document.createElement("button");
    saveBtn.type = "button";
    saveBtn.textContent = "Save Reply";
    saveBtn.style.cssText =
      "padding:.5rem .9rem;border:0;border-radius:.5rem;background:var(--color-primary);color:var(--color-white);font:600 .875rem system-ui;cursor:pointer";
    saveBtn.addEventListener("click", () => {
      item.row.dataset.reply = textarea.value.trim();
      reviewDialog.close();
    });

    footer.append(cancelBtn, saveBtn);
    reviewDialog.append(heading, quote, textarea, footer);
    reviewDialog.showModal();
    textarea.focus();
  };

  getReviewRows().forEach((row) => {
    const actionButtons = Array.from(
      row.querySelectorAll("td:last-child button"),
    );
    const viewBtn = actionButtons[0];
    const replyBtn = actionButtons[1];

    if (viewBtn) {
      viewBtn.type = "button";
      viewBtn.setAttribute("aria-label", "View review");
      viewBtn.title = "View review";
      viewBtn.addEventListener("click", () => openViewModal(extractRowData(row)));
    }
    if (replyBtn) {
      replyBtn.type = "button";
      replyBtn.setAttribute("aria-label", "Reply to review");
      replyBtn.title = "Reply to review";
      replyBtn.addEventListener("click", () =>
        openReplyModal(extractRowData(row)),
      );
    }
  });

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    applyFilters();
  });
  searchInput.addEventListener("input", applyFilters);
  [ratingSelect, productSelect, dateFromInput, dateToInput].forEach(
    (control) => {
      control.addEventListener("change", applyFilters);
    },
  );
  clearButton.addEventListener("click", () => {
    form.reset();
    applyFilters();
  });

  const observer = new MutationObserver((mutations) => {
    const rowStructureChanged = mutations.some(
      (mutation) => mutation.type === "childList",
    );
    if (rowStructureChanged) {
      syncProductOptions();
      applyFilters();
    }
  });
  observer.observe(tableBody, { childList: true });

  syncProductOptions();
  applyFilters();
})();
