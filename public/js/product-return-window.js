(() => {
  function initialize() {
    document.querySelectorAll('[data-window-exclusion]').forEach((checkbox) => {
      if (checkbox.dataset.initialized === 'true') return;
      checkbox.dataset.initialized = 'true';
      const input = document.getElementById(`${checkbox.dataset.windowExclusion}-days`);
      if (!input) return;
      const update = () => {
        input.disabled = checkbox.checked;
        if (checkbox.checked) input.value = '';
      };
      checkbox.addEventListener('change', update);
      update();
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, { once: true });
  else initialize();
  document.addEventListener('admin:main-updated', initialize);
})();
