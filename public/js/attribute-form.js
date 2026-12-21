(() => {
  const form = document.querySelector("[data-attribute-form]");
  if (!form || form.dataset.ready === "true") {
    return;
  }

  form.dataset.ready = "true";
  const input = form.querySelector("#attribute-option-input");
  const addButton = form.querySelector("[data-add-attribute-option]");
  const list = form.querySelector("[data-attribute-options-list]");
  const hiddenInputs = form.querySelector("[data-attribute-options-inputs]");
  const values = [];

  try {
    const initialValues = JSON.parse(form.dataset.initialOptions || "[]");
    if (Array.isArray(initialValues)) {
      initialValues.forEach((value) => {
        if (typeof value === "string" && value.trim()) {
          values.push(value.trim());
        }
      });
    }
  } catch (error) {
    console.error("Attribute values could not be loaded.", error);
  }

  const render = () => {
    list.replaceChildren();
    hiddenInputs.replaceChildren();
    values.forEach((value, index) => {
      const chip = document.createElement("span");
      chip.className = "inline-flex items-center gap-2 rounded-full bg-primary-alpha-16 px-3 py-1 text-xs font-semibold text-primary-dark";
      const label = document.createElement("span");
      label.textContent = value;
      const remove = document.createElement("button");
      remove.type = "button";
      remove.className = "inline-flex items-center justify-center rounded-full text-primary-dark hover:text-error focus:outline-none";
      remove.setAttribute("aria-label", `Remove ${value}`);
      remove.textContent = "×";
      remove.addEventListener("click", () => {
        values.splice(index, 1);
        render();
      });
      chip.append(label, remove);
      list.append(chip);

      const hidden = document.createElement("input");
      hidden.type = "hidden";
      hidden.name = "options[]";
      hidden.value = value;
      hiddenInputs.append(hidden);
    });
  };

  const addValues = () => {
    const entries = input.value.split(",").map((value) => value.trim()).filter(Boolean);
    if (!entries.length) {
      input.focus();
      return;
    }
    entries.forEach((entry) => {
      if (!values.some((value) => value.toLocaleLowerCase() === entry.toLocaleLowerCase())) {
        values.push(entry);
      }
    });
    input.value = "";
    input.focus();
    render();
  };

  addButton.addEventListener("click", addValues);
  input.addEventListener("keydown", (event) => {
    if (event.key === "Enter" || event.key === ",") {
      event.preventDefault();
      addValues();
    }
  });
  form.addEventListener("submit", (event) => {
    if (!values.length) {
      event.preventDefault();
      input.focus();
      input.setCustomValidity("Add at least one value.");
      input.reportValidity();
      input.addEventListener("input", () => input.setCustomValidity(""), { once: true });
    }
  });
  render();
})();
