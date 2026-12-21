(() => {
  const picker = document.querySelector('[data-product-tags]');
  if (!picker) return;

  const search = picker.querySelector('[data-tag-search]');
  const options = [...picker.querySelectorAll('[data-tag-option]')];
  const optionPanel = picker.querySelector('[data-tag-options]');
  const chips = picker.querySelector('[data-tag-chips]');
  const inputs = picker.querySelector('[data-tag-inputs]');
  const selected = new Set([...inputs.querySelectorAll('input[name="tag_ids[]"]')].map((input) => input.value));

  const render = () => {
    inputs.replaceChildren();
    chips.replaceChildren();

    selected.forEach((id) => {
      const option = options.find((item) => item.dataset.tagId === id);
      if (!option) return;

      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'tag_ids[]';
      input.value = id;
      inputs.append(input);

      const chip = document.createElement('span');
      chip.className = 'inline-flex items-center gap-2 rounded-full bg-primary/10 px-3 py-1.5 text-sm font-medium text-primary-dark';
      chip.append(document.createTextNode(option.dataset.tagName));

      const remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'text-primary-dark hover:text-red-600';
      remove.setAttribute('aria-label', `Remove ${option.dataset.tagName}`);
      remove.textContent = '×';
      remove.addEventListener('click', () => {
        selected.delete(id);
        render();
      });
      chip.append(remove);
      chips.append(chip);
    });

    options.forEach((option) => {
      const isSelected = selected.has(option.dataset.tagId);
      option.hidden = isSelected || !option.dataset.tagName.toLowerCase().includes(search.value.trim().toLowerCase());
      option.setAttribute('aria-selected', String(isSelected));
    });
  };

  search.addEventListener('focus', () => {
    optionPanel.classList.remove('hidden');
    search.setAttribute('aria-expanded', 'true');
    render();
  });
  search.addEventListener('input', render);
  search.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      optionPanel.classList.add('hidden');
      search.setAttribute('aria-expanded', 'false');
    }
  });
  options.forEach((option) => {
    option.addEventListener('click', () => {
      selected.add(option.dataset.tagId);
      search.value = '';
      render();
      search.focus();
    });
  });
  document.addEventListener('click', (event) => {
    if (!picker.contains(event.target)) {
      optionPanel.classList.add('hidden');
      search.setAttribute('aria-expanded', 'false');
    }
  });

  render();
})();
