document.addEventListener('change', (event) => {
  const select = event.target.closest('[data-admin-per-page]');
  if (!select) return;

  const url = new URL(window.location.href);
  url.searchParams.set('per_page', select.value);
  url.searchParams.delete('page');
  window.location.assign(url.toString());
});

document.addEventListener('keydown', (event) => {
  const input = event.target.closest('[data-admin-page-input]');
  if (!input || event.key !== 'Enter') return;

  event.preventDefault();
  const page = Number(input.value);
  if (!input.checkValidity() || !Number.isInteger(page)) {
    input.reportValidity();
    return;
  }

  const url = new URL(window.location.href);
  url.searchParams.set(input.dataset.pageName, String(page));
  window.location.assign(url.toString());
});
