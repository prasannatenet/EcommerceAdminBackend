(() => {
  const section = document.querySelector('[data-product-seo]');
  if (!section) return;

  const field = (name) => document.querySelector(`[name="${name}"]`);
  const name = field('name');
  const productTitle = field('title_name');
  const title = field('meta_title');
  const description = field('meta_description');
  const slug = field('seo_slug');
  const canonical = field('canonical_url');
  const cleanText = (value) => value.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim();
  const makeSlug = (value) => value.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  const initialTitle = productTitle?.value.trim() || name?.value.trim() || '';
  let slugEdited = Boolean(slug.value && slug.value !== makeSlug(initialTitle));
  let titleEdited = Boolean(title.value);
  let canonicalEdited = Boolean(canonical.value && canonical.value !== `${section.dataset.previewBase.replace(/\/$/, '')}/${slug.value}`);
  const update = () => {
    const productName = name?.value.trim() || 'Product name';
    const productSlug = slug.value.trim() || makeSlug(productTitle?.value.trim() || productName);
    description.placeholder = cleanText(field('short_description')?.value || field('description')?.value || productName).slice(0, 160);
    const base = section.dataset.previewBase.replace(/\/$/, '');
    const url = `${base}/${encodeURIComponent(productSlug)}`;
    if (!canonicalEdited) canonical.value = url;
    section.querySelector('[data-seo-domain]').textContent = window.location.host;
    section.querySelector('[data-seo-url]').textContent = canonical.value || url;
    section.querySelector('[data-seo-title]').textContent = title.value.trim() || productName;
    section.querySelector('[data-seo-description]').textContent = description.value.trim() || description.placeholder;
    for (const [key, min, max] of [['meta_title', 50, 60], ['meta_description', 150, 160]]) {
      const counter = section.querySelector(`[data-seo-counter="${key}"]`);
      const length = field(key).value.length;
      counter.textContent = `${length} characters ${length >= min && length <= max ? '✓ Recommended' : `· Aim for ${min}–${max}`}`;
      counter.classList.toggle('text-green-700', length >= min && length <= max);
      counter.classList.toggle('text-amber-700', length < min || length > max);
    }
  };

  name?.addEventListener('input', () => {
    if (!slugEdited && !productTitle?.value.trim()) slug.value = makeSlug(name.value);
    if (!titleEdited) title.value = name.value;
    update();
  });
  productTitle?.addEventListener('input', () => {
    if (!slugEdited) slug.value = makeSlug(productTitle.value.trim() || name?.value.trim() || '');
    update();
  });
  title.addEventListener('input', () => { titleEdited = Boolean(title.value); update(); });
  slug.addEventListener('input', () => { slugEdited = Boolean(slug.value); update(); });
  canonical.addEventListener('input', () => { canonicalEdited = Boolean(canonical.value); update(); });
  for (const key of ['meta_description', 'short_description', 'description']) field(key)?.addEventListener('input', update);
  for (const key of ['og_image', 'twitter_image']) {
    field(key)?.addEventListener('change', (event) => {
      const image = section.querySelector(`[data-seo-image="${key}"]`);
      const file = event.target.files[0];
      if (!file) return;
      image.src = URL.createObjectURL(file);
      image.classList.remove('hidden');
    });
  }
  if (!titleEdited && name?.value) title.value = name.value;
  update();
})();
