window.DashboardCharts.initialize();

const reportTable = document.querySelector("main table");
const searchInput = document.querySelector('main input[role="combobox"]');
const exportButton = document.querySelector("main button");

if (reportTable && searchInput) {
  const reportRows = [...reportTable.querySelectorAll("tbody tr")];

  searchInput.addEventListener("input", () => {
    const query = searchInput.value.trim().toLocaleLowerCase();

    reportRows.forEach((row) => {
      row.hidden = !row.textContent.toLocaleLowerCase().includes(query);
    });
  });
}

if (reportTable && exportButton) {
  exportButton.addEventListener("click", () => {
    const rows = [...reportTable.querySelectorAll("tr")].map((row) =>
      [...row.querySelectorAll("th, td")]
        .slice(1)
        .map((cell) => `"${cell.textContent.trim().replaceAll('"', '""')}"`)
        .join(","),
    );
    const downloadUrl = URL.createObjectURL(
      new Blob([rows.join("\r\n")], { type: "text/csv;charset=utf-8" }),
    );
    const downloadLink = document.createElement("a");

    downloadLink.href = downloadUrl;
    downloadLink.download = "sales-reports.csv";
    downloadLink.click();
    URL.revokeObjectURL(downloadUrl);
  });
}
