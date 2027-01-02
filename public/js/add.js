(() => {
  const main = document.querySelector("main");
  if (!main) {
    console.error("Product form is missing its main content.");
    return;
  }

  const stockForm = main.querySelector("[data-stock-form]");
  if (stockForm) {
    const productSelect = stockForm.querySelector("[data-stock-product]");
    const currentStock = stockForm.querySelector("[data-current-stock]");
    const resultingStock = stockForm.querySelector("[data-resulting-stock]");
    const quantityInput = stockForm.querySelector("#quantity");
    const capacityMessage = stockForm.querySelector("[data-stock-capacity-message]");
    const variantPicker = stockForm.querySelector("[data-variant-stock-picker]");
    const variantSelect = stockForm.querySelector("[data-stock-variant]");
    const saveButton = stockForm.querySelector("[data-save-stock]");
    const productCard = stockForm.querySelector("[data-selected-product-card]");
    const productImage = stockForm.querySelector("[data-product-image]");
    const productImagePlaceholder = stockForm.querySelector("[data-product-image-placeholder]");
    let initialVariantIndex = stockForm.dataset.currentVariantIndex || "";
    let currentStockQuantity = 0;
    let requiresVariantSelection = false;

    if (
      !productSelect ||
      !currentStock ||
      !resultingStock ||
      !quantityInput ||
      !variantPicker ||
      !variantSelect ||
      !saveButton ||
      !productCard ||
      !productImage ||
      !productImagePlaceholder
    ) {
      console.error("The stock form is missing product detail fields.");
      return;
    }

    const updateSelectedProduct = () => {
      const selectedProduct = productSelect.selectedOptions[0];
      const hasProduct = Boolean(selectedProduct?.value);
      const aggregateStock = hasProduct ? Number(selectedProduct.dataset.stock) || 0 : 0;
      const isVariableProduct = selectedProduct?.dataset.type === "variable";
      let variants = [];
      try {
        variants = JSON.parse(selectedProduct?.dataset.variants || "[]");
      } catch (error) {
        console.error("Product variations could not be loaded for stock entry.", error);
      }
      const preferredVariantIndex = initialVariantIndex || variantSelect.value;
      const activeVariants = variants
        .map((variant, index) => ({ variant, index }))
        .filter(({ variant }) => Array.isArray(variant.attributes) && variant.attributes.length);
      requiresVariantSelection = isVariableProduct;
      variantPicker.hidden = !isVariableProduct;
      variantSelect.disabled = !isVariableProduct;
      variantSelect.replaceChildren(new Option(isVariableProduct ? "Choose an active variation" : "", ""));
      activeVariants.forEach(({ variant, index }) => {
        const label = variant.label || variant.attributes.map((attribute) => `${attribute.option}: ${attribute.value}`).join(" / ");
        const option = new Option(`${label} · ${Number(variant.stock_quantity) || 0} units`, String(index));
        option.dataset.stock = String(Number(variant.stock_quantity) || 0);
        option.dataset.label = label;
        variantSelect.add(option);
      });
      if (preferredVariantIndex && activeVariants.some(({ index }) => index === Number(preferredVariantIndex))) {
        variantSelect.value = preferredVariantIndex;
      }
      initialVariantIndex = "";

      const hasVariant = isVariableProduct && Boolean(variantSelect.value);
      const selectedVariant = hasVariant
        ? activeVariants.find(({ index }) => index === Number(variantSelect.value))?.variant
        : null;
      currentStockQuantity = selectedVariant
        ? Number(selectedVariant.stock_quantity) || 0
        : isVariableProduct
          ? 0
          : aggregateStock;
      const availableCapacity = Math.min(
        4294967295 - aggregateStock,
        selectedVariant ? 4294967295 - currentStockQuantity : 4294967295,
      );
      const canAddStock = hasProduct && (!requiresVariantSelection || selectedVariant !== null);
      productCard.hidden = !hasProduct;
      currentStock.textContent = canAddStock ? currentStockQuantity.toLocaleString("en-IN") : "—";
      quantityInput.max = String(availableCapacity);
      saveButton.disabled = !canAddStock || availableCapacity === 0;
      if (capacityMessage) {
        if (!hasProduct) {
          capacityMessage.textContent = "Select a product to see the maximum quantity you can add.";
        } else if (requiresVariantSelection && activeVariants.length === 0) {
          capacityMessage.textContent = "This product has no active variations available for stock.";
        } else if (requiresVariantSelection && !selectedVariant) {
          capacityMessage.textContent = "Choose an active variation to add stock to it.";
        } else if (availableCapacity === 0) {
          capacityMessage.textContent = "This product is already at the maximum stock quantity.";
        } else {
          capacityMessage.textContent = `You can add up to ${availableCapacity.toLocaleString("en-IN")} units.`;
        }
      }

      if (hasProduct) {
        productCard.querySelector("[data-product-name]").textContent = selectedProduct.dataset.name || "Unnamed product";
        productCard.querySelector("[data-product-code]").textContent = selectedProduct.dataset.code || "";
        productCard.querySelector("[data-product-sku]").textContent = selectedProduct.dataset.sku || "Not set";
        productCard.querySelector("[data-product-category]").textContent = selectedProduct.dataset.category || "Not set";
        productCard.querySelector("[data-product-type]").textContent = (selectedProduct.dataset.type || "simple").replaceAll("_", " ");
        productCard.querySelector("[data-product-brand]").textContent = selectedProduct.dataset.brand || "Not set";
        productCard.querySelector("[data-product-variant]").textContent = selectedVariant?.label || selectedProduct.dataset.variant || "Not set";
        productCard.querySelector("[data-product-seller]").textContent = selectedProduct.dataset.seller || "Not set";
        productCard.querySelector("[data-product-sale-price]").textContent = (Number(selectedProduct.dataset.salePrice) || 0).toLocaleString("en-IN", {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2,
        });
        productCard.querySelector("[data-product-stock-tracking]").textContent = selectedProduct.dataset.manageStock === "yes" ? "Enabled" : "Disabled";
      }

      const imageUrl = selectedProduct?.dataset.image;
      productImage.hidden = !imageUrl;
      productImage.classList.toggle("hidden", !imageUrl);
      productImagePlaceholder.classList.toggle("hidden", Boolean(imageUrl));
      if (imageUrl) {
        productImage.src = imageUrl;
        productImage.alt = `${selectedProduct.dataset.name || "Product"} image`;
      } else {
        productImage.removeAttribute("src");
        productImage.alt = "";
      }

      updateResultingStock();
    };

    const updateResultingStock = () => {
      const addedQuantity = Number(quantityInput.value);
      const selectedVariant = requiresVariantSelection && variantSelect.value !== "";
      const hasSelection = Boolean(productSelect.value) && (!requiresVariantSelection || selectedVariant);
      resultingStock.textContent = hasSelection
        ? (currentStockQuantity + (Number.isInteger(addedQuantity) && addedQuantity > 0 ? addedQuantity : 0)).toLocaleString("en-IN")
        : "—";
    };

    productSelect.addEventListener("change", () => {
      initialVariantIndex = "";
      variantSelect.value = "";
      updateSelectedProduct();
    });
    variantSelect.addEventListener("change", updateSelectedProduct);
    quantityInput.addEventListener("input", updateResultingStock);
    productImage.addEventListener("error", () => {
      productImage.hidden = true;
      productImage.classList.add("hidden");
      productImagePlaceholder.classList.remove("hidden");
    });
    updateSelectedProduct();
    return;
  }

  const form = main.querySelector("#product-form");
  if (!form) {
    return;
  }

  const productName = main.querySelector("#_R_1ianpfivabrb_");
  const slug = main.querySelector("#_R_2ianpfivabrb_");
  const regularPrice = main.querySelector("#regular-price");
  const discountType = main.querySelector("#discount-type");
  const discountValue = main.querySelector("#discount-value");
  const salePrice = main.querySelector("#sale-price");
  const manageStock = main.querySelector("#manage-stock");
  const stockQuantity = main.querySelector("#stock-quantity");

  if (
    !productName ||
    !slug ||
    !regularPrice ||
    !discountType ||
    !discountValue ||
    !salePrice ||
    !manageStock ||
    !stockQuantity
  ) {
    console.error("Required product form fields are missing.");
    return;
  }

  let slugWasEdited = false;
  slug.addEventListener("input", () => {
    slugWasEdited = true;
  });
  productName.addEventListener("input", () => {
    if (!slugWasEdited) {
      slug.value = productName.value
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-|-$/g, "");
    }
  });

  const updateSalePrice = () => {
    const regular = Math.max(0, Number(regularPrice.value) || 0);
    const discount = Math.max(0, Number(discountValue.value) || 0);
    let calculated = regular;

    if (discountType.value === "percentage") {
      calculated = regular * (1 - Math.min(discount, 100) / 100);
    } else if (discountType.value === "fixed") {
      calculated = Math.max(0, regular - discount);
    }

    salePrice.value = `INR ${calculated.toFixed(2)}`;
  };

  const updateDiscountInput = () => {
    const hasDiscount = discountType.value !== "none";
    discountValue.disabled = !hasDiscount;
    discountValue.max =
      discountType.value === "percentage" ? "100" : regularPrice.value;
    updateSalePrice();
  };

  regularPrice.addEventListener("input", updateDiscountInput);
  discountType.addEventListener("change", updateDiscountInput);
  discountValue.addEventListener("input", updateSalePrice);
  updateDiscountInput();

  manageStock.addEventListener("change", () => {
    stockQuantity.disabled = !manageStock.checked;
  });
  stockQuantity.disabled = !manageStock.checked;

  const productTypeLabel = Array.from(main.querySelectorAll("label")).find(
    (label) => label.textContent.replace(/\s+/g, " ").trim() === "Product Type",
  );
  const productTypeInput =
    productTypeLabel &&
    (productTypeLabel.parentElement.querySelector('input[role="combobox"]') ||
      main.querySelector('input[name="product_type"][role="combobox"]'));
  if (productTypeLabel && productTypeInput) {
    const productTypeWrapper = productTypeInput.parentElement;
    const productTypeSelect = document.createElement("select");
    productTypeSelect.id = "product-type";
    productTypeSelect.name = "product_type";
    productTypeSelect.className =
      "h-14 w-full border-none bg-transparent px-3.5 text-sm text-light-primary-text focus:outline-none";
    [
      ["simple", "Simple Product"],
      ["variable", "Variable Product"],
    ].forEach(([value, label]) => {
      const option = document.createElement("option");
      option.value = value;
      option.textContent = label;
      productTypeSelect.appendChild(option);
    });
    productTypeSelect.value = form.dataset.currentProductType || "simple";
    productTypeWrapper.replaceChildren(productTypeSelect);
    productTypeLabel.htmlFor = productTypeSelect.id;
    productTypeLabel.classList.remove(
      "top-1/2",
      "-translate-y-1/2",
      "scale-100",
      "text-light-disabled-text",
    );
    productTypeLabel.classList.add(
      "top-2",
      "-translate-y-4",
      "scale-75",
      "text-primary",
    );

    const variantHeading = Array.from(main.querySelectorAll("h2")).find(
      (heading) => heading.textContent.trim() === "Variant",
    );
    const variantCard =
      variantHeading && variantHeading.closest(".bg-white.rounded-2xl");
    if (variantCard) {
      const groupsContainer = variantCard.querySelector("[data-variant-groups]");
      const groupTemplate = variantCard.querySelector("[data-variant-group-template]");
      const addGroupButton = variantCard.querySelector("[data-add-variant-group]");
      const combinationCount = variantCard.querySelector("[data-variant-count]");
      const combinationList = variantCard.querySelector("[data-variant-combination-list]");
      const excludedSection = variantCard.querySelector("[data-variant-excluded-section]");
      const excludedList = variantCard.querySelector("[data-variant-excluded-list]");
      const excludedInputs = variantCard.querySelector("[data-excluded-variant-inputs]");
      const variantError = variantCard.querySelector("[data-variant-error]");
      const primaryAttributeId = variantCard.querySelector("[data-primary-attribute-id]");
      const primaryAttributeValue = variantCard.querySelector("[data-primary-attribute-value]");

      if (
        !groupsContainer ||
        !groupTemplate ||
        !addGroupButton ||
        !combinationCount ||
        !combinationList ||
        !excludedSection ||
        !excludedList ||
        !excludedInputs ||
        !primaryAttributeId ||
        !primaryAttributeValue
      ) {
        console.error("The product variation form is incomplete.");
        return;
      }

      variantCard.hidden = productTypeSelect.value !== "variable";
      productTypeSelect.addEventListener("change", () => {
        variantCard.hidden = productTypeSelect.value !== "variable";
        updateCombinations();
      });

      const parseJson = (value, fallback = []) => {
        try {
          return JSON.parse(value || "[]");
        } catch (error) {
          console.error("Saved product variations could not be loaded.", error);
          return fallback;
        }
      };
      const excludedVariantKeys = new Set(parseJson(form.dataset.currentExcludedVariantKeys));
      let groups = parseJson(form.dataset.currentVariantGroups);
      const savedVariants = parseJson(form.dataset.currentVariants);
      if (!groups.length) {
        const groupedValues = new Map();
        savedVariants.forEach((variant) => {
          (variant.attributes || []).forEach((attribute) => {
            const key = String(attribute.attribute_id);
            if (!groupedValues.has(key)) {
              groupedValues.set(key, { attribute_id: key, values: [] });
            }
            const values = groupedValues.get(key).values;
            if (!values.includes(attribute.value)) {
              values.push(attribute.value);
            }
          });
        });
        groups = Array.from(groupedValues.values());
      }
      if (!groups.length && form.dataset.currentAttributeId) {
        groups = [{
          attribute_id: form.dataset.currentAttributeId,
          values: form.dataset.currentAttributeValue ? [form.dataset.currentAttributeValue] : [],
        }];
      }

      const getAttributeOption = (select) => select.selectedOptions[0];
      const createValueOptions = (group, selectedValues, groupIndex) => {
        const valuesContainer = group.querySelector("[data-group-values]");
        const attributeSelect = group.querySelector("[data-group-attribute]");
        const selectedOption = getAttributeOption(attributeSelect);
        let values = [];
        try {
          values = JSON.parse(selectedOption?.dataset.values || "[]");
        } catch (error) {
          values = [];
        }
        valuesContainer.replaceChildren();
        values.forEach((value, valueIndex) => {
          const label = document.createElement("label");
          label.className = "inline-flex cursor-pointer items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-2 text-sm text-light-primary-text";
          const checkbox = document.createElement("input");
          checkbox.type = "checkbox";
          checkbox.name = `variant_groups[${groupIndex}][values][]`;
          checkbox.value = value;
          checkbox.checked = selectedValues.includes(value);
          checkbox.className = "size-4 accent-primary";
          checkbox.addEventListener("change", updateCombinations);
          label.append(checkbox, document.createTextNode(value));
          valuesContainer.appendChild(label);
        });
        if (!values.length) {
          const message = document.createElement("p");
          message.className = "text-sm text-light-secondary-text";
          message.textContent = "Choose an attribute with available values.";
          valuesContainer.appendChild(message);
        }
      };

      const selectedGroups = () => Array.from(groupsContainer.querySelectorAll("[data-variant-group]")).map((group) => {
        const attributeSelect = group.querySelector("[data-group-attribute]");
        const option = getAttributeOption(attributeSelect);
        return {
          attribute_id: attributeSelect.value,
          option: option?.dataset.name || option?.textContent.trim() || "",
          values: Array.from(group.querySelectorAll('[data-group-values] input:checked')).map((input) => input.value),
        };
      });
      const getVariantKey = (attributes) => btoa(unescape(encodeURIComponent(JSON.stringify(
        attributes.map((attribute) => [Number(attribute.attribute_id), attribute.value]),
      ))));
      const addCombinationRow = (list, label, buttonText, onClick) => {
        const item = document.createElement("li");
        item.className = "flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2";
        const text = document.createElement("span");
        text.textContent = label;
        const button = document.createElement("button");
        button.type = "button";
        button.className = "shrink-0 rounded-full px-2 py-1 text-xs font-semibold text-primary hover:bg-primary/10";
        button.textContent = buttonText;
        button.addEventListener("click", onClick);
        item.append(text, button);
        list.appendChild(item);
      };

      const updateCombinations = () => {
        const groupRows = Array.from(groupsContainer.querySelectorAll("[data-variant-group]"));
        groupRows.forEach((group) => {
          const select = group.querySelector("[data-group-attribute]");
          const usedByOtherGroup = new Set(groupRows
            .filter((otherGroup) => otherGroup !== group)
            .map((otherGroup) => otherGroup.querySelector("[data-group-attribute]").value)
            .filter(Boolean));
          Array.from(select.options).forEach((option) => {
            option.disabled = Boolean(option.value && usedByOtherGroup.has(option.value));
          });
        });

        const currentGroups = selectedGroups();
        const validGroups = currentGroups.filter((group) => group.attribute_id && group.values.length);
        const combinationTotal = validGroups.reduce((total, group) => total * group.values.length, 1);
        const combinations = [];
        if (validGroups.length === currentGroups.length && validGroups.length && combinationTotal <= 100) {
          const build = (index, attributes) => {
            if (index === validGroups.length) {
              combinations.push(attributes);
              return;
            }
            const group = validGroups[index];
              group.values.forEach((value) => build(index + 1, [...attributes, {
                attribute_id: Number(group.attribute_id),
                option: group.option,
                value,
              }]));
          };
          build(0, []);
        }

        const allCombinationKeys = new Set(combinations.map(getVariantKey));
        Array.from(excludedVariantKeys).forEach((key) => {
          if (!allCombinationKeys.has(key)) {
            excludedVariantKeys.delete(key);
          }
        });
        combinationCount.textContent = String(
          validGroups.length === currentGroups.length
            ? combinationTotal - excludedVariantKeys.size
            : 0,
        );
        combinationList.replaceChildren();
        excludedList.replaceChildren();
        excludedSection.hidden = excludedVariantKeys.size === 0;
        excludedInputs.replaceChildren();
        combinations.slice(0, 100).forEach((attributes, index) => {
          const key = getVariantKey(attributes);
          const label = `${index + 1}. ${attributes.map((attribute) => `${attribute.option}: ${attribute.value}`).join(" / ")}`;
          if (excludedVariantKeys.has(key)) {
            addCombinationRow(excludedList, label, "Restore", () => {
              excludedVariantKeys.delete(key);
              updateCombinations();
            });
          } else {
            addCombinationRow(combinationList, label, "Remove", () => {
              excludedVariantKeys.add(key);
              updateCombinations();
            });
          }
        });
        excludedVariantKeys.forEach((key) => {
          const input = document.createElement("input");
          input.type = "hidden";
          input.name = "excluded_variant_keys[]";
          input.value = key;
          excludedInputs.appendChild(input);
        });

        const firstGroup = currentGroups[0];
        primaryAttributeId.value = firstGroup?.attribute_id || "";
        primaryAttributeValue.value = firstGroup?.values[0] || "";
        if (variantError) {
          variantError.textContent = validGroups.length === currentGroups.length && combinationTotal > 100
            ? "Choose fewer values. A product can have at most 100 combinations."
            : productTypeSelect.value === "variable" && !currentGroups.length
              ? "Add at least one variation attribute and choose one or more values."
            : "";
        }
      };

      const appendGroup = (initialGroup = {}) => {
        if (groupsContainer.children.length >= 5) {
          if (variantError) {
            variantError.textContent = "A product can have at most five variation attributes.";
          }
          return;
        }
        const group = groupTemplate.content.firstElementChild.cloneNode(true);
        const attributeSelect = group.querySelector("[data-group-attribute]");
        const groupIndex = groupsContainer.children.length;
        attributeSelect.name = `variant_groups[${groupIndex}][attribute_id]`;
        attributeSelect.value = initialGroup.attribute_id || "";
        createValueOptions(group, initialGroup.values || [], groupIndex);
        attributeSelect.addEventListener("change", () => {
          const duplicateAttribute = Array.from(groupsContainer.querySelectorAll("[data-group-attribute]"))
            .some((otherSelect) => otherSelect !== attributeSelect && otherSelect.value === attributeSelect.value && attributeSelect.value);
          if (duplicateAttribute) {
            attributeSelect.value = "";
          }
          createValueOptions(group, [], Array.from(groupsContainer.children).indexOf(group));
          updateCombinations();
        });
        group.querySelector("[data-remove-variant-group]").addEventListener("click", () => {
          group.remove();
          Array.from(groupsContainer.children).forEach((row, index) => {
            row.querySelector("[data-group-attribute]").name = `variant_groups[${index}][attribute_id]`;
            row.querySelectorAll('[data-group-values] input').forEach((input) => {
              input.name = `variant_groups[${index}][values][]`;
            });
          });
          updateCombinations();
        });
        groupsContainer.appendChild(group);
        updateCombinations();
      };

      groups.forEach(appendGroup);
      addGroupButton.addEventListener("click", () => appendGroup());
      updateCombinations();
    }
  }

  const statusLabels = new Set(["Publish", "Published", "Draft", "Pending"]);
  const publishButton = Array.from(main.querySelectorAll("button")).find(
    (button) => statusLabels.has(button.textContent.trim()),
  );
  if (publishButton) {
    const statusWrapper = publishButton.parentElement;
    const statusLabel = document.createElement("label");
    statusLabel.htmlFor = "product-status";
    statusLabel.className =
      "mb-1 block text-xs font-medium text-light-secondary-text";
    statusLabel.textContent = "Status";
    const statusSelect = document.createElement("select");
    statusSelect.id = "product-status";
    statusSelect.name = "status";
    statusSelect.className =
      "h-9 w-full rounded-full border border-gray-500/20 bg-white px-3 text-sm text-light-primary-text focus:border-primary focus:outline-none";
    [
      ["published", "Active (Published)"],
      ["draft", "Draft"],
      ["pending", "Pending Review"],
    ].forEach(([value, label]) => {
      const option = document.createElement("option");
      option.value = value;
      option.textContent = label;
      statusSelect.appendChild(option);
    });
    statusWrapper.className = "w-full sm:w-48";
    statusWrapper.replaceChildren(statusLabel, statusSelect);
    statusSelect.value = form.dataset.currentStatus || "published";
  }

  const mediaInputs = [
    { input: main.querySelector("[data-primary-image]"), label: "primary image" },
    {
      input: main.querySelector("[data-additional-images]"),
      label: "additional images",
    },
    { input: main.querySelector("[data-product-videos]"), label: "videos" },
  ];

  mediaInputs.forEach(({ input, label }) => {
    const dropzone = input && input.nextElementSibling;
    if (!input || !dropzone) {
      console.error(`The ${label} upload control is incomplete.`);
      return;
    }

    dropzone.setAttribute("role", "button");
    dropzone.tabIndex = 0;
    dropzone.setAttribute("aria-label", `Choose ${label}`);
    const fileDescription = dropzone.querySelector("p.text-xs");
    const originalDescription = fileDescription && fileDescription.textContent;
    const previewImage = main.querySelector("[data-primary-image-preview]");
    const noPrimaryImage = main.querySelector("[data-no-primary-image]");
    const additionalPreviews = main.querySelector("[data-additional-image-previews]");
    const videoPreviews = main.querySelector("[data-product-video-preview]");

    if (previewImage) {
      previewImage.addEventListener("error", () => {
        previewImage.classList.add("hidden");
        if (noPrimaryImage) noPrimaryImage.classList.remove("hidden");
      });
    }

    const updateFileDescription = () => {
      if (!fileDescription || !input.files.length) {
        if (fileDescription) {
          fileDescription.textContent = originalDescription;
        }
        if (additionalPreviews) {
          additionalPreviews.querySelectorAll("[data-selected-preview]").forEach((preview) => {
            URL.revokeObjectURL(preview.dataset.previewUrl);
            preview.remove();
          });
          const emptyMessage = additionalPreviews.querySelector("[data-no-additional-images]");
          if (emptyMessage) {
            emptyMessage.hidden = false;
          }
        }
        if (videoPreviews) {
          videoPreviews.querySelectorAll("[data-selected-preview]").forEach((preview) => {
            URL.revokeObjectURL(preview.dataset.previewUrl);
            preview.remove();
          });
          const emptyMessage = videoPreviews.querySelector("[data-no-product-video]");
          if (emptyMessage) {
            emptyMessage.hidden = false;
          }
        }
        return;
      }

      fileDescription.textContent = Array.from(input.files)
        .map((file) => file.name)
        .join(", ");

      if (previewImage && input.files[0] && input.files[0].type.startsWith("image/")) {
        const objectUrl = URL.createObjectURL(input.files[0]);
        previewImage.src = objectUrl;
        previewImage.classList.remove("hidden");
        if (noPrimaryImage) noPrimaryImage.classList.add("hidden");
        previewImage.onload = () => URL.revokeObjectURL(objectUrl);
      }

      if (additionalPreviews && input.matches("[data-additional-images]")) {
        additionalPreviews.querySelectorAll("[data-selected-preview]").forEach((preview) => {
          URL.revokeObjectURL(preview.dataset.previewUrl);
          preview.remove();
        });
        Array.from(input.files)
          .filter((file) => file.type.startsWith("image/"))
          .forEach((file) => {
            const objectUrl = URL.createObjectURL(file);
            const figure = document.createElement("figure");
            figure.className = "min-w-0 overflow-hidden rounded-xl border border-primary bg-white";
            figure.dataset.selectedPreview = "";
            figure.dataset.previewUrl = objectUrl;
            const image = document.createElement("img");
            image.src = objectUrl;
            image.alt = `Selected additional image: ${file.name}`;
            image.className = "h-32 w-full bg-gray-50 object-contain";
            const caption = document.createElement("figcaption");
            caption.className = "truncate px-2 py-1.5 text-xs text-light-secondary-text";
            caption.textContent = file.name;
            figure.append(image, caption);
            additionalPreviews.append(figure);
          });
        const emptyMessage = additionalPreviews.querySelector("[data-no-additional-images]");
        if (emptyMessage) {
          emptyMessage.hidden = input.files.length > 0;
        }
      }

      if (videoPreviews && input.matches("[data-product-videos]")) {
        videoPreviews.querySelectorAll("[data-selected-preview]").forEach((preview) => {
          URL.revokeObjectURL(preview.dataset.previewUrl);
          preview.remove();
        });
        const videoFile = input.files[0];
        if (videoFile) {
          const objectUrl = URL.createObjectURL(videoFile);
          const figure = document.createElement("figure");
          figure.className = "min-w-0 overflow-hidden rounded-xl border border-primary bg-white";
          figure.dataset.selectedPreview = "";
          figure.dataset.previewUrl = objectUrl;
          const video = document.createElement("video");
          video.controls = true;
          video.preload = "metadata";
          video.className = "h-32 w-full bg-black object-contain";
          video.setAttribute("aria-label", `Selected product video: ${videoFile.name}`);
          video.src = objectUrl;
          const caption = document.createElement("figcaption");
          caption.className = "truncate px-3 py-2 text-xs text-light-secondary-text";
          caption.textContent = videoFile.name;
          figure.append(video, caption);
          videoPreviews.append(figure);
        }
        const emptyMessage = videoPreviews.querySelector("[data-no-product-video]");
        if (emptyMessage) {
          emptyMessage.hidden = Boolean(videoFile);
        }
      }
    };

    dropzone.addEventListener("click", () => input.click());
    dropzone.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        input.click();
      }
    });
    input.addEventListener("change", updateFileDescription);
    dropzone.addEventListener("dragover", (event) => {
      event.preventDefault();
      dropzone.classList.add("border-primary");
    });
    dropzone.addEventListener("dragleave", () => {
      dropzone.classList.remove("border-primary");
    });
    dropzone.addEventListener("drop", (event) => {
      event.preventDefault();
      dropzone.classList.remove("border-primary");
      if (event.dataTransfer && event.dataTransfer.files.length) {
        input.files = event.dataTransfer.files;
        updateFileDescription();
      }
    });
  });

  const cancelLink = Array.from(main.querySelectorAll("button")).find(
    (button) => button.textContent.trim() === "Cancel",
  );
  if (cancelLink) {
    const link = document.createElement("a");
    link.href = cancelLink.dataset.cancelUrl || "/admin/products";
    link.className = cancelLink.className;
    link.textContent = "Cancel";
    cancelLink.replaceWith(link);
  }
})();
