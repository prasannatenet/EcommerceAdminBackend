(() => {
  const main = document.querySelector("main");
  const table = main?.querySelector("table");
  const body = table?.querySelector("tbody");

  if (!main || !table || !body || main.dataset.inventoryReady) {
    return;
  }

  main.dataset.inventoryReady = "true";

  const rows = Array.from(body.querySelectorAll("tr"));
  const search = main.querySelector('input[placeholder="Search..."]');
  const exportButton = Array.from(main.querySelectorAll("button")).find(
    (button) => button.textContent.trim() === "Export",
  );
  const headerCheckbox = table.querySelector("thead input[type=checkbox]");
  const pagination = main.querySelector(".bg-white > div:last-child");
  const paginationButtons = Array.from(pagination?.querySelectorAll("button") ?? []);
  const previousButton = paginationButtons[0];
  const nextButton = paginationButtons.at(-1);
  const pageNumberButtons = paginationButtons.slice(1, -1);
  const pageSize = 5;
  const filters = { category: "", date: "" };
  let currentPage = 1;
  let filteredRows = rows;

  const normalizedText = (value) => value.replace(/\s+/g, " ").trim().toLowerCase();
  const cellText = (row, index) => row.cells[index]?.textContent.replace(/\s+/g, " ").trim() ?? "";
  const uniqueValues = (index) => [...new Set(rows.map((row) => cellText(row, index)))].filter(Boolean);

  const filterButtons = Array.from(main.querySelectorAll("button")).filter((button) =>
    ["Category", "Date"].includes(button.textContent.trim()),
  );

  filterButtons.forEach((button) => {
    const filterName = button.textContent.trim().toLowerCase();
    const valueIndex = filterName === "category" ? 3 : 6;
    const options = [filterName === "category" ? "All categories" : "All dates", ...uniqueValues(valueIndex)];
    const wrapper = button.parentElement;
    const menu = document.createElement("div");
    menu.hidden = true;
    menu.setAttribute("role", "listbox");
    menu.style.cssText = "position:absolute;top:calc(100% + .35rem);left:0;right:0;z-index:30;max-height:16rem;overflow:auto;padding:.25rem;border:1px solid #e5e7eb;border-radius:.75rem;background:#fff;box-shadow:0 12px 24px #0002";

    options.forEach((option, index) => {
      const optionButton = document.createElement("button");
      optionButton.type = "button";
      optionButton.textContent = option;
      optionButton.setAttribute("role", "option");
      optionButton.setAttribute("aria-selected", String(index === 0));
      optionButton.style.cssText = "display:block;width:100%;padding:.5rem .65rem;border:0;border-radius:.5rem;background:#fff;color:#212b36;text-align:left;font:500 .875rem/1.4 inherit;cursor:pointer";
      optionButton.addEventListener("mouseenter", () => { optionButton.style.background = "#f3f4f6"; });
      optionButton.addEventListener("mouseleave", () => { optionButton.style.background = "#fff"; });
      optionButton.addEventListener("click", () => {
        filters[filterName] = index === 0 ? "" : option;
        button.querySelector("span")?.replaceChildren(document.createTextNode(index === 0 ? filterName[0].toUpperCase() + filterName.slice(1) : option));
        menu.hidden = true;
        button.setAttribute("aria-expanded", "false");
        updateTable();
      });
      menu.appendChild(optionButton);
    });

    wrapper.style.position = "relative";
    wrapper.appendChild(menu);
    button.setAttribute("aria-expanded", "false");
    button.addEventListener("click", () => {
      const open = menu.hidden;
      main.querySelectorAll('[role="listbox"]').forEach((otherMenu) => { otherMenu.hidden = true; });
      menu.hidden = !open;
      button.setAttribute("aria-expanded", String(open));
    });
    document.addEventListener("click", (event) => {
      if (!wrapper.contains(event.target)) {
        menu.hidden = true;
        button.setAttribute("aria-expanded", "false");
      }
    });
  });

  const updatePagination = (pageCount) => {
    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= pageCount;
    pageNumberButtons.forEach((button, index) => {
      const page = index + 1;
      button.hidden = page > pageCount;
      button.textContent = String(page);
      button.classList.toggle("bg-primary-lighter", page === currentPage);
      button.classList.toggle("text-primary-dark", page === currentPage);
      button.classList.toggle("font-semibold", page === currentPage);
      button.classList.toggle("text-gray-600", page !== currentPage);
      button.setAttribute("aria-current", page === currentPage ? "page" : "false");
    });
  };

  const updateTable = () => {
    const query = normalizedText(search?.value ?? "");
    filteredRows = rows.filter((row) => {
      const matchesQuery = !query || normalizedText(row.textContent).includes(query);
      const matchesCategory = !filters.category || cellText(row, 3) === filters.category;
      const matchesDate = !filters.date || cellText(row, 6) === filters.date;
      return matchesQuery && matchesCategory && matchesDate;
    });

    const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
    currentPage = Math.min(currentPage, pageCount);
    const pageRows = new Set(filteredRows.slice((currentPage - 1) * pageSize, currentPage * pageSize));

    rows.forEach((row) => {
      row.hidden = !pageRows.has(row);
      const checkbox = row.querySelector('input[type="checkbox"]');
      if (!pageRows.has(row) && checkbox) {
        checkbox.checked = false;
      }
    });

    if (headerCheckbox) {
      const visibleCheckboxes = [...pageRows].map((row) => row.querySelector('input[type="checkbox"]')).filter(Boolean);
      headerCheckbox.checked = visibleCheckboxes.length > 0 && visibleCheckboxes.every((checkbox) => checkbox.checked);
      headerCheckbox.indeterminate = visibleCheckboxes.some((checkbox) => checkbox.checked) && !headerCheckbox.checked;
    }

    updatePagination(pageCount);
  };

  search?.addEventListener("input", () => {
    currentPage = 1;
    updateTable();
  });

  headerCheckbox?.addEventListener("change", () => {
    rows.filter((row) => !row.hidden).forEach((row) => {
      const checkbox = row.querySelector('input[type="checkbox"]');
      if (checkbox) checkbox.checked = headerCheckbox.checked;
    });
    updateTable();
  });

  rows.forEach((row) => {
    row.querySelector('input[type="checkbox"]')?.addEventListener("change", updateTable);
  });

  previousButton?.addEventListener("click", () => {
    currentPage = Math.max(1, currentPage - 1);
    updateTable();
  });
  nextButton?.addEventListener("click", () => {
    currentPage = Math.min(Math.ceil(filteredRows.length / pageSize), currentPage + 1);
    updateTable();
  });
  pageNumberButtons.forEach((button, index) => {
    button.addEventListener("click", () => {
      currentPage = index + 1;
      updateTable();
    });
  });

  exportButton?.addEventListener("click", () => {
    const selectedRows = rows.filter((row) => row.querySelector('input[type="checkbox"]')?.checked);
    const rowsToExport = selectedRows.length ? selectedRows : filteredRows;
    const headings = [...table.querySelectorAll("thead th")].slice(1).map((cell) => cell.textContent.trim());
    const values = rowsToExport.map((row) => [...row.cells].slice(1).map((cell) => cell.textContent.replace(/\s+/g, " ").trim()));
    const csv = [headings, ...values].map((line) => line.map((value) => `"${value.replaceAll('"', '""')}"`).join(",")).join("\r\n");
    const url = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" }));
    const download = document.createElement("a");
    download.href = url;
    download.download = "inventory.csv";
    download.click();
    URL.revokeObjectURL(url);
  });

  updateTable();
})();
