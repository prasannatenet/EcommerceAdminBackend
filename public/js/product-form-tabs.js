(() => {
  const initialize = () => {
    const form = document.querySelector('#product-form');
    const tabList = form?.querySelector('[data-product-tabs]');
    if (!tabList || tabList.dataset.initialized) return;
    tabList.dataset.initialized = 'true';

    const tabs = Array.from(tabList.querySelectorAll('[data-product-tab]'));
    const panels = Array.from(form.querySelectorAll('[data-product-panel]'));
    const activate = (tab, focus = false) => {
      tabs.forEach((item) => {
        const selected = item === tab;
        item.setAttribute('aria-selected', String(selected));
        item.tabIndex = selected ? 0 : -1;
        item.classList.toggle('bg-primary', selected);
        item.classList.toggle('text-white', selected);
        item.classList.toggle('text-light-secondary-text', !selected);
        item.classList.toggle('hover:bg-gray-100', !selected);
      });
      panels.forEach((panel) => {
        panel.hidden = panel.dataset.productPanel !== tab.dataset.productTab;
      });
      if (focus) tab.focus();
    };

    tabList.addEventListener('click', (event) => {
      const tab = event.target.closest('[data-product-tab]');
      if (tab && tabList.contains(tab)) activate(tab);
    });
    tabList.addEventListener('keydown', (event) => {
      const current = tabs.indexOf(document.activeElement);
      if (current < 0) return;
      let next = current;
      if (event.key === 'ArrowRight') next = (current + 1) % tabs.length;
      else if (event.key === 'ArrowLeft') next = (current - 1 + tabs.length) % tabs.length;
      else if (event.key === 'Home') next = 0;
      else if (event.key === 'End') next = tabs.length - 1;
      else return;
      event.preventDefault();
      activate(tabs[next], true);
    });

    form.addEventListener('invalid', (event) => {
      const panel = event.target.closest('[data-product-panel]');
      const tab = tabs.find((item) => item.dataset.productTab === panel?.dataset.productPanel);
      if (tab) activate(tab);
    }, true);

    const errorFields = JSON.parse(form.dataset.errorFields || '[]');
    const firstErrorPanel = panels.find((panel) => errorFields.some((name) => {
      const fieldName = name.split('.')[0];
      return panel.querySelector(`[name="${fieldName}"], [name="${fieldName}[]"]`);
    }));
    const firstErrorTab = tabs.find((tab) => tab.dataset.productTab === firstErrorPanel?.dataset.productPanel);
    if (firstErrorTab) activate(firstErrorTab);
  };

  initialize();
  document.addEventListener('admin:main-updated', initialize);
})();
