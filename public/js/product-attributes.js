(() => {
  const attributeSelect = document.querySelector("[data-product-attribute]");
  const valueSelect = document.querySelector("[data-product-attribute-value]");
  if (!attributeSelect || !valueSelect || attributeSelect.dataset.ready === "true") {
    return;
  }

  attributeSelect.dataset.ready = "true";
  const renderValues = (preferredValue = "") => {
    const selectedOption = attributeSelect.selectedOptions[0];
    let values = [];
    try {
      values = JSON.parse(selectedOption?.dataset.values || "[]");
    } catch (error) {
      console.error("Selected product attribute values could not be loaded.", error);
    }

    valueSelect.replaceChildren(new Option(values.length ? "Choose a value" : "No values available", ""));
    values.forEach((value) => valueSelect.add(new Option(value, value)));
    if (values.includes(preferredValue)) {
      valueSelect.value = preferredValue;
    }
    valueSelect.disabled = values.length === 0;
    valueSelect.required = attributeSelect.value !== "";
    valueSelect.setCustomValidity("");
  };

  const initialValue = valueSelect.dataset.currentValue || "";
  attributeSelect.addEventListener("change", () => renderValues());
  renderValues(initialValue);
})();
