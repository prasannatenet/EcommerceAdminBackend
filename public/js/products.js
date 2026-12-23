(() => {
  document.addEventListener("change", (event) => {
    const target = event.target instanceof Element ? event.target : null;
    const statusSelect = target?.closest('[data-product-status-form] select[name="status"]');
    statusSelect?.form?.requestSubmit();
  });

  const main = document.querySelector("main");
  const heading = main && Array.from(main.querySelectorAll("h3")).find(
    (item) => item.textContent.trim() === "Product List",
  );
  const card = heading && heading.closest(".bg-white.rounded-2xl.w-full");
  const table = card && card.querySelector("table");
  const body = table && table.tBodies[0];
  const header = table && table.tHead && table.tHead.rows[0];
  const addLink = heading && heading.parentElement.querySelector("[data-product-create-link]");

  if (!main || !card || !table || !body || !header || !addLink) {
    return;
  }

  const originalRows = Array.from(body.rows);
  const rows = originalRows.filter((row) => row.cells.length >= 8);
  const headings = ["Product ID", "Image", "Product Name", "Type", "SKU", "Price", "Stock", "Category", "Tags", "Status", "Actions"];
  header.replaceChildren(...headings.map((label) => {
    const cell = document.createElement("th");
    cell.className = "h-12 p-3 whitespace-nowrap text-left align-middle text-light-primary-text text-sm font-semibold";
    cell.textContent = label;
    return cell;
  }));
  table.classList.add("min-w-[900px]");

  const products = rows.map((row) => {
    const cells = Array.from(row.cells);
    const productImage = cells[2].querySelector("img");
    const name = row.dataset.productName || cells[2].textContent.trim();
    const product = {
      row,
      name,
      sku: row.dataset.productSku || "",
      type: row.dataset.productType || "simple",
      category: row.dataset.productCategory || "",
      categoryId: row.dataset.productCategoryId || "",
      brand: row.dataset.productBrand || "",
      tags: (row.dataset.productTags || "").split(/\s+/).filter(Boolean),
    };
    const productCodeCell = cells[1].cloneNode(true);
    productCodeCell.className = "px-3 py-3.5 whitespace-nowrap font-mono text-xs text-light-secondary-text";
    const imageCell = document.createElement("td");
    imageCell.className = "px-3 py-3.5";
    if (productImage) {
      const image = productImage.cloneNode(true);
      image.className = "size-12 shrink-0 rounded-lg border border-gray-200 object-cover";
      imageCell.appendChild(image);
    } else {
      const placeholder = document.createElement("div");
      placeholder.className = "flex size-12 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-semibold text-gray-400";
      placeholder.textContent = "No image";
      placeholder.setAttribute("aria-label", "No product image");
      imageCell.appendChild(placeholder);
    }
    const nameCell = document.createElement("td");
    nameCell.className = "px-3 py-3.5 font-semibold text-sm text-light-primary-text";
    nameCell.textContent = product.name;
    const typeCell = document.createElement("td");
    typeCell.className = "px-3 py-3.5 whitespace-nowrap";
    typeCell.textContent = product.type === "variable" ? "Variable" : "Simple";
    const skuCell = document.createElement("td");
    skuCell.className = "px-3 py-3.5 whitespace-nowrap font-mono text-xs text-light-secondary-text";
    skuCell.textContent = product.sku || "—";
    const stockCell = document.createElement("td");
    stockCell.className = "px-3 py-3.5 whitespace-nowrap";
    stockCell.textContent = row.dataset.productStock || "—";
    const tagsCell = document.createElement("td");
    tagsCell.className = "px-3 py-3.5 whitespace-nowrap";
    tagsCell.textContent = product.tags.join(", ") || "—";
    const cellsToRender = [productCodeCell, imageCell, nameCell, typeCell, skuCell, cells[4].cloneNode(true), stockCell, cells[3].cloneNode(true), tagsCell, cells[6].cloneNode(true), cells[7].cloneNode(true)];
    cellsToRender.forEach((cell) => {
      cell.classList.remove("first:pl-5", "last:pr-5");
      cell.classList.add("whitespace-nowrap");
    });
    row.replaceChildren(...cellsToRender);
    return product;
  });

  const emptyRow = originalRows.find((row) => row.cells.length < 8);
  if (emptyRow) {
    emptyRow.cells[0].colSpan = headings.length;
  }

  const titleRow = heading.parentElement;
  heading.textContent = "All Products";
  addLink.textContent = "Add Product";
  const count = document.createElement("span");
  count.className = "rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-light-secondary-text";
  count.textContent = `${products.length} items`;
  titleRow.insertBefore(count, addLink);

  const toolbarInput = main.querySelector('input[placeholder="Search..."]');
  const toolbar = toolbarInput && toolbarInput.parentElement.parentElement.parentElement;
  if (!toolbar) {
    return;
  }
  const search = document.createElement("input");
  search.type = "search";
  search.placeholder = "Product name or SKU...";
  search.setAttribute("aria-label", "Search product name or SKU");
  search.className = "h-10 w-full rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text placeholder:text-light-secondary-text focus:border-primary focus:outline-none sm:w-[300px]";
  const filters = document.createElement("div");
  filters.className = "flex flex-wrap items-center gap-3";
  const makeFilter = (label, allLabel, values, getValue) => {
    const select = document.createElement("select");
    select.setAttribute("aria-label", `Filter by ${label.toLowerCase()}`);
    select.className = "h-10 min-w-[130px] rounded-full border border-gray-300 bg-gray-50 px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none";
    const all = document.createElement("option");
    all.value = "";
    all.textContent = allLabel;
    select.appendChild(all);
    Array.from(new Set(values.flatMap(getValue).filter(Boolean))).sort().forEach((value) => {
      const option = document.createElement("option");
      option.value = value;
      option.textContent = value;
      select.appendChild(option);
    });
    filters.appendChild(select);
    return select;
  };
  const typeFilter = makeFilter("Type", "All Types", products, (product) => [product.type]);
  let categoryOptions = [];
  try {
    categoryOptions = JSON.parse(table.dataset.categoryOptions || "[]");
  } catch (error) {
    console.error("Unable to load product category filters.", error);
  }
  const categoryFilter = document.createElement("select");
  categoryFilter.setAttribute("aria-label", "Filter by category");
  categoryFilter.className = "h-10 min-w-[130px] rounded-full border border-gray-300 bg-gray-50 px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none";
  const allCategories = document.createElement("option");
  allCategories.value = "";
  allCategories.textContent = "All Categories";
  categoryFilter.appendChild(allCategories);
  categoryOptions.forEach((category) => {
    const option = document.createElement("option");
    option.value = String(category.id);
    option.textContent = category.name;
    categoryFilter.appendChild(option);
  });
  filters.appendChild(categoryFilter);
  const brandFilter = makeFilter("Brand", "All Brands", products, (product) => [product.brand]);
  const tagFilter = makeFilter("Tag", "All Tags", products, (product) => product.tags);
  const apply = document.createElement("button");
  apply.type = "button";
  apply.className = "h-10 rounded-full bg-primary px-4 text-sm font-medium text-white hover:bg-primary-dark";
  apply.textContent = "Apply";
  filters.appendChild(apply);
  const searchWrapper = document.createElement("div");
  searchWrapper.className = "w-full sm:w-[300px]";
  searchWrapper.appendChild(search);
  toolbar.className = "flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between";
  toolbar.replaceChildren(searchWrapper, filters);

  const updateProducts = () => {
    const query = search.value.trim().toLowerCase();
    let visible = 0;
    products.forEach((product) => {
      const matches = (!query || product.name.toLowerCase().includes(query) || product.sku.toLowerCase().includes(query)) &&
        (!typeFilter.value || product.type === typeFilter.value) &&
        (!categoryFilter.value || product.categoryId === categoryFilter.value) &&
        (!brandFilter.value || product.brand === brandFilter.value) &&
        (!tagFilter.value || product.tags.includes(tagFilter.value));
      product.row.hidden = !matches;
      if (matches) visible += 1;
    });
    if (emptyRow) emptyRow.hidden = visible > 0;
    count.textContent = visible === products.length ? `${products.length} items` : `${visible} of ${products.length} items`;
  };
  search.addEventListener("input", updateProducts);
  [typeFilter, categoryFilter, brandFilter, tagFilter].forEach((filter) => filter.addEventListener("change", updateProducts));
  apply.addEventListener("click", updateProducts);
})();
