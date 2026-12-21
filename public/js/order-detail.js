(() => {
  const statusSelect = document.getElementById("order-status-select");
  const paymentStatusSelect = document.getElementById("payment-status-select");
  const updateOrderBtn = document.getElementById("update-order-btn");

  const orderStatusBadge = document.getElementById("order-status-badge");
  const summaryStatusBadge = document.getElementById("summary-status-badge");
  const paymentStatusBadge = document.getElementById("payment-status-badge");
  const summaryPaymentBadge = document.getElementById("summary-payment-badge");

  const orderShipmentsBadge = document.getElementById("order-shipments-badge");
  const summaryShipmentsBadge = document.getElementById(
    "summary-shipments-badge",
  );
  const shipmentsTbody = document.getElementById("shipments-tbody");
  const shipmentsEmptyRow = document.getElementById("shipments-empty-row");
  const addShipmentBtn = document.getElementById("add-shipment-btn");

  const downloadInvoiceBtn = document.getElementById("download-invoice-btn");
  const cancelReasonInput = document.getElementById("cancel-reason-input");
  const cancelOrderBtn = document.getElementById("cancel-order-btn");
  const summaryUpdatedDate = document.getElementById("summary-updated-date");

  if (
    !statusSelect ||
    !paymentStatusSelect ||
    !updateOrderBtn ||
    !orderStatusBadge ||
    !summaryStatusBadge ||
    !paymentStatusBadge ||
    !summaryPaymentBadge ||
    !orderShipmentsBadge ||
    !summaryShipmentsBadge ||
    !shipmentsTbody ||
    !shipmentsEmptyRow ||
    !addShipmentBtn ||
    !downloadInvoiceBtn ||
    !cancelReasonInput ||
    !cancelOrderBtn ||
    !summaryUpdatedDate
  ) {
    return;
  }

  const badgeClassBase =
    "px-2.5 py-0.5 inline-flex items-center justify-center rounded-full text-xs font-semibold ";

  const getBadgeTone = (value) => {
    const normalized = (value || "").toLowerCase();
    if (
      normalized === "delivered" ||
      normalized === "paid" ||
      normalized === "shipped"
    ) {
      return "bg-primary-alpha-16 text-primary-dark";
    }
    if (
      normalized === "cancelled" ||
      normalized === "failed" ||
      normalized === "refunded"
    ) {
      return "bg-error-alpha-16 text-error-dark";
    }
    return "bg-warning-alpha-16 text-warning-dark";
  };

  const formatToday = () =>
    new Date().toLocaleDateString("en-US", {
      month: "short",
      day: "2-digit",
      year: "numeric",
    });

  const applyStatuses = () => {
    const orderStatus = statusSelect.value;
    const paymentStatus = paymentStatusSelect.value;

    const orderTone = getBadgeTone(orderStatus);
    [orderStatusBadge, summaryStatusBadge].forEach((badge) => {
      badge.textContent = orderStatus;
      badge.className = badgeClassBase + orderTone;
    });

    const paymentTone = getBadgeTone(paymentStatus);
    [paymentStatusBadge, summaryPaymentBadge].forEach((badge) => {
      badge.textContent = paymentStatus;
      badge.className = badgeClassBase + paymentTone;
    });

    summaryUpdatedDate.textContent = formatToday();
  };

  updateOrderBtn.addEventListener("click", applyStatuses);

  const syncShipmentCount = () => {
    const rows = Array.from(shipmentsTbody.rows).filter(
      (row) => row !== shipmentsEmptyRow,
    );
    const count = rows.length;
    shipmentsEmptyRow.hidden = count > 0;
    orderShipmentsBadge.textContent = String(count);
    summaryShipmentsBadge.textContent = String(count);
  };

  // Modal for adding a shipment using theme variables
  const shipmentDialog = document.createElement("dialog");
  shipmentDialog.setAttribute("aria-label", "Add Shipment");
  shipmentDialog.style.cssText =
    "width:min(32rem,calc(100% - 2rem));margin:auto;padding:1.5rem;border:1px solid var(--color-gray-300);border-radius:1rem;background:var(--color-white);color:var(--color-light-primary-text);box-shadow:0 20px 60px #0003;font:400 .875rem/1.5 system-ui,sans-serif";
  shipmentDialog.addEventListener("click", (event) => {
    if (event.target === shipmentDialog) {
      shipmentDialog.close();
    }
  });

  const dialogTitle = document.createElement("h2");
  dialogTitle.textContent = "Add Shipment";
  dialogTitle.style.cssText = "margin:0 0 1rem;font:700 1.125rem/1.4 system-ui";

  const dialogForm = document.createElement("form");
  dialogForm.style.cssText = "display:grid;gap:.75rem";

  const createField = (labelText, name, type = "text", placeholder = "") => {
    const wrapper = document.createElement("div");
    const label = document.createElement("label");
    label.textContent = labelText;
    label.htmlFor = `shipment-${name}`;
    label.style.cssText =
      "display:block;margin-bottom:.25rem;font-weight:600;color:var(--color-light-primary-text)";

    let control;
    if (type === "select") {
      control = document.createElement("select");
      ["In Transit", "Pending", "Out for Delivery", "Delivered"].forEach(
        (status) => {
          const opt = document.createElement("option");
          opt.value = status;
          opt.textContent = status;
          control.appendChild(opt);
        },
      );
    } else {
      control = document.createElement("input");
      control.type = type;
      control.placeholder = placeholder;
    }

    control.id = `shipment-${name}`;
    control.name = name;
    control.style.cssText =
      "box-sizing:border-box;width:100%;height:2.35rem;padding:0 .75rem;border:1px solid var(--color-gray-300);border-radius:.5rem;background:var(--color-gray-100);color:var(--color-light-primary-text);font-size:.875rem";

    wrapper.append(label, control);
    return { wrapper, control };
  };

  const partnerField = createField(
    "Partner",
    "partner",
    "text",
    "e.g. Delhivery, BlueDart",
  );
  partnerField.control.required = true;
  const trackingField = createField(
    "Tracking",
    "tracking",
    "text",
    "Tracking number",
  );
  trackingField.control.required = true;
  const urlField = createField(
    "Tracking URL",
    "url",
    "url",
    "https://tracking.example.com/...",
  );
  const shipStatusField = createField("Status", "status", "select");
  const shippedField = createField("Shipped", "shipped", "date");
  const deliveredField = createField("Delivered", "delivered", "date");
  const eventsField = createField(
    "Tracking Events",
    "events",
    "text",
    "e.g. Picked up from warehouse",
  );

  const formActions = document.createElement("div");
  formActions.style.cssText =
    "display:flex;justify-content:flex-end;gap:.5rem;margin-top:.5rem";

  const closeModalBtn = document.createElement("button");
  closeModalBtn.type = "button";
  closeModalBtn.textContent = "Cancel";
  closeModalBtn.style.cssText =
    "padding:.5rem .95rem;border:1px solid var(--color-gray-300);border-radius:.5rem;background:var(--color-white);color:var(--color-light-primary-text);font:600 .875rem system-ui;cursor:pointer";
  closeModalBtn.addEventListener("click", () => shipmentDialog.close());

  const saveShipmentBtn = document.createElement("button");
  saveShipmentBtn.type = "submit";
  saveShipmentBtn.textContent = "Save Shipment";
  saveShipmentBtn.style.cssText =
    "padding:.5rem .95rem;border:0;border-radius:.5rem;background:var(--color-primary);color:var(--color-white);font:600 .875rem system-ui;cursor:pointer";

  formActions.append(closeModalBtn, saveShipmentBtn);
  dialogForm.append(
    partnerField.wrapper,
    trackingField.wrapper,
    urlField.wrapper,
    shipStatusField.wrapper,
    shippedField.wrapper,
    deliveredField.wrapper,
    eventsField.wrapper,
    formActions,
  );

  dialogForm.addEventListener("submit", (event) => {
    event.preventDefault();
    const row = document.createElement("tr");
    row.className = "border-b border-gray-500/20 hover:bg-gray-50/50";

    const addCell = (content) => {
      const td = document.createElement("td");
      td.className =
        "px-4 py-3 text-sm text-light-secondary-text whitespace-nowrap";
      if (typeof content === "string") {
        td.textContent = content || "—";
      } else {
        td.appendChild(content);
      }
      row.appendChild(td);
    };

    addCell(partnerField.control.value.trim());
    addCell(trackingField.control.value.trim());

    const urlVal = urlField.control.value.trim();
    if (urlVal) {
      const link = document.createElement("a");
      link.href = urlVal;
      link.target = "_blank";
      link.rel = "noopener noreferrer";
      link.className = "text-primary font-medium hover:underline";
      link.textContent = "Track";
      addCell(link);
    } else {
      addCell("—");
    }

    const statusBadge = document.createElement("span");
    statusBadge.textContent = shipStatusField.control.value;
    statusBadge.className =
      badgeClassBase + getBadgeTone(shipStatusField.control.value);
    addCell(statusBadge);

    addCell(shippedField.control.value || "—");
    addCell(deliveredField.control.value || "—");
    addCell(eventsField.control.value.trim() || "—");

    const removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.textContent = "Remove";
    removeBtn.className =
      "text-xs font-semibold text-error hover:underline cursor-pointer bg-transparent border-0 p-0";
    removeBtn.addEventListener("click", () => {
      row.remove();
      syncShipmentCount();
    });
    addCell(removeBtn);

    shipmentsTbody.appendChild(row);
    dialogForm.reset();
    shipmentDialog.close();
    syncShipmentCount();
    summaryUpdatedDate.textContent = formatToday();
  });

  shipmentDialog.append(dialogTitle, dialogForm);
  document.body.appendChild(shipmentDialog);

  addShipmentBtn.addEventListener("click", () => {
    shipmentDialog.showModal();
    partnerField.control.focus();
  });

  downloadInvoiceBtn.addEventListener("click", () => {
    window.print();
  });

  cancelOrderBtn.addEventListener("click", () => {
    statusSelect.value = "Cancelled";
    applyStatuses();
    cancelOrderBtn.disabled = true;
    cancelOrderBtn.textContent = "Order Cancelled";
    if (cancelReasonInput.value.trim()) {
      cancelReasonInput.readOnly = true;
    }
  });

  syncShipmentCount();
})();
