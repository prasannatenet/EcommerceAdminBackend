(() => {
  const section = document.querySelector("[data-product-recommendations]");
  if (!section) {
    return;
  }

  let products = [];
  try {
    products = JSON.parse(section.dataset.products || "[]");
  } catch (error) {
    console.error("Unable to load product recommendations.", error);
  }

  const productCategorySelect = section.querySelector("#category_id");
  const categorySelect = section.querySelector("#cross-sell-category");

  ["upsell", "cross-sell"].forEach((type) => {
    const search = section.querySelector(`[data-recommendation-search="${type}"]`);
    const valueInput = section.querySelector(`[data-recommendation-value="${type}"]`);
    const results = section.querySelector(`#${type === "upsell" ? "upsell" : "cross-sell"}-results`);
    const selected = section.querySelector(`#selected-${type === "upsell" ? "upsells" : "cross-sells"}`);
    if (!search || !valueInput || !results || !selected) {
      return;
    }

    let selectedNames = (valueInput.value || "").split(",").map((name) => name.trim()).filter(Boolean);

    const renderSelected = () => {
      selected.replaceChildren();
      if (selectedNames.length === 0) {
        selected.textContent = `No ${type === "upsell" ? "upsells" : "cross-sells"} selected.`;
        return;
      }

      selectedNames.forEach((name) => {
        const chip = document.createElement("span");
        chip.className = "mr-2 mb-2 inline-flex items-center gap-2 rounded-full bg-primary-lighter/30 px-3 py-1 text-primary";
        chip.append(document.createTextNode(name));
        const remove = document.createElement("button");
        remove.type = "button";
        remove.textContent = "×";
        remove.setAttribute("aria-label", `Remove ${name}`);
        remove.addEventListener("click", () => {
          selectedNames = selectedNames.filter((selectedName) => selectedName !== name);
          valueInput.value = selectedNames.join(", ");
          renderSelected();
        });
        chip.append(remove);
        selected.append(chip);
      });
      valueInput.value = selectedNames.join(", ");
    };

    const renderResults = () => {
      const query = search.value.trim().toLocaleLowerCase();
      results.replaceChildren();
      const currentCategoryId = productCategorySelect?.value || section.dataset.currentCategory || "";
      const selectedCrossCategoryId = categorySelect?.value || "";
      if ((type === "upsell" && !currentCategoryId) || (type === "cross-sell" && !selectedCrossCategoryId)) {
        results.classList.add("hidden");
        return;
      }

      const matches = products.filter((product) => {
        const matchesName = product.name.toLocaleLowerCase().includes(query);
        const notSelected = !selectedNames.includes(product.name);
        if (type === "upsell") {
          return matchesName && notSelected && String(product.category_id || "") === String(currentCategoryId);
        }

        return matchesName && notSelected && String(product.category_id || "") === String(selectedCrossCategoryId);
      });

      matches.forEach((product) => {
        const option = document.createElement("button");
        option.type = "button";
        option.role = "option";
        option.className = "block w-full px-3 py-2 text-left text-sm hover:bg-primary/10";
        option.textContent = `${product.name} · ${product.category_name || "Uncategorized"}`;
        option.addEventListener("click", () => {
          selectedNames.push(product.name);
          valueInput.value = selectedNames.join(", ");
          search.value = "";
          results.classList.add("hidden");
          renderSelected();
        });
        results.append(option);
      });

      if (matches.length === 0) {
        const empty = document.createElement("p");
        empty.className = "px-3 py-2 text-sm text-light-secondary-text";
        empty.textContent = type === "upsell"
          ? "No products from this category match."
          : "Choose a category and search for products in it.";
        results.append(empty);
      }
      results.classList.remove("hidden");
    };

    search.addEventListener("input", renderResults);
    search.addEventListener("focus", renderResults);
    categorySelect?.addEventListener("change", () => {
      if (type === "cross-sell") {
        selectedNames = [];
        valueInput.value = "";
        renderSelected();
        renderResults();
      }
    });
    productCategorySelect?.addEventListener("change", () => {
      if (type === "upsell") {
        selectedNames = [];
        valueInput.value = "";
        renderSelected();
        renderResults();
      }
    });
    document.addEventListener("click", (event) => {
      if (!results.contains(event.target) && event.target !== search) {
        results.classList.add("hidden");
      }
    });
    renderSelected();
    renderResults();
  });
})();
