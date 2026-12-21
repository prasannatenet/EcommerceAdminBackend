(() => {
  if (!window.categoryTreeToggleHandlerReady) {
    window.categoryTreeToggleHandlerReady = true;
    document.addEventListener("click", (event) => {
      const target = event.target instanceof Element ? event.target : null;
      const toggle = target?.closest("[data-category-tree-toggle]");
      if (!toggle) {
        return;
      }

      const childPanel = document.getElementById(toggle.getAttribute("aria-controls"));
      if (!childPanel) {
        return;
      }

      const isExpanded = toggle.getAttribute("aria-expanded") === "true";
      const willExpand = !isExpanded;
      childPanel.hidden = !willExpand;
      toggle.setAttribute("aria-expanded", String(willExpand));
      const categoryName = toggle.closest("[data-category-tree-row]")?.querySelector("[data-category-name]")?.textContent.trim() || "category";
      toggle.setAttribute("aria-label", (willExpand ? "Collapse " : "Expand ") + categoryName + " subcategories");
      toggle.querySelector("svg path:first-child")?.classList.toggle("hidden", !willExpand);
      toggle.querySelector("[data-category-toggle-plus]")?.classList.toggle("hidden", willExpand);
    });
  }

  const imageInput = document.querySelector("[data-category-image]");
  const dropzone = document.querySelector("[data-category-dropzone]");
  const preview = document.querySelector("[data-category-preview]");
  const form = document.querySelector("[data-category-form]");

  if (imageInput && dropzone && preview) {
    const showPreview = (file) => {
      if (!file || !file.type.startsWith("image/")) {
        return;
      }

      preview.src = URL.createObjectURL(file);
      preview.classList.remove("hidden");
      dropzone.querySelector("p").textContent = file.name;
    };

    dropzone.addEventListener("click", () => imageInput.click());
    dropzone.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        imageInput.click();
      }
    });
    imageInput.addEventListener("change", () => showPreview(imageInput.files[0]));
    dropzone.addEventListener("dragover", (event) => event.preventDefault());
    dropzone.addEventListener("drop", (event) => {
      event.preventDefault();
      const [file] = event.dataTransfer.files;
      if (!file) {
        return;
      }
      const transfer = new DataTransfer();
      transfer.items.add(file);
      imageInput.files = transfer.files;
      showPreview(file);
    });
  }

  const searchForm = document.querySelector("[data-category-search-form]");
  if (searchForm) {
    searchForm.querySelector('input[name="q"]')?.addEventListener("keydown", (event) => {
      if (event.key === "Enter") {
        event.preventDefault();
        searchForm.requestSubmit();
      }
    });
  }

  if (form) {
    form.addEventListener("submit", (event) => {
      const file = imageInput?.files[0];
      if (file && file.size > 3 * 1024 * 1024) {
        event.preventDefault();
        window.alert("The category image must be 3 MB or smaller.");
      }
    });
  }
})();
