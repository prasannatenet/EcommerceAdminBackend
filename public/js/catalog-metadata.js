(() => {
  if (window.catalogMetadataReady) {
    return;
  }

  window.catalogMetadataReady = true;
  document.addEventListener("change", (event) => {
    const target = event.target;
    if (!(target instanceof HTMLInputElement) || !target.matches("[data-select-all]")) {
      return;
    }

    const table = target.closest("table");
    table?.querySelectorAll("tbody input[type=checkbox]").forEach((checkbox) => {
      checkbox.checked = target.checked;
    });
  });

})();
