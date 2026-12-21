(() => {
  const form = document.querySelector('form[data-brand-form]') || document.querySelector('form[enctype="multipart/form-data"]');
  if (!form) return;

  const name = form.querySelector('[data-brand-name]');
  const slug = form.querySelector('[data-brand-slug]');
  let slugWasEdited = Boolean(slug.value);

  slug.addEventListener('input', () => {
    slugWasEdited = slug.value.length > 0;
  });
  name.addEventListener('input', () => {
    if (!slugWasEdited) {
      slug.value = name.value
        .toLowerCase()
        .normalize('NFKD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
    }
  });

  form.querySelectorAll('[data-brand-image-input]').forEach((input) => {
    input.addEventListener('change', () => {
      const file = input.files?.[0];
      const preview = document.getElementById(input.dataset.previewTarget);
      if (!file || !preview) return;

      if (preview.dataset.objectUrl) URL.revokeObjectURL(preview.dataset.objectUrl);
      const objectUrl = URL.createObjectURL(file);
      preview.dataset.objectUrl = objectUrl;
      preview.src = objectUrl;
      preview.classList.remove('hidden');
    });
  });
})();
