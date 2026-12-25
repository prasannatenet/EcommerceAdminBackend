(() => {
  function initialize() {
    const wrapper = document.querySelector('[data-description-editor]');
    const content = wrapper?.querySelector('[data-description-content]');
    const textarea = document.getElementById('product-description');
    if (!wrapper || !content || !textarea || wrapper.dataset.initialized === 'true') return;
    wrapper.dataset.initialized = 'true';

    let savedRange = null;
    const sync = () => { textarea.value = content.innerHTML; textarea.dispatchEvent(new Event('input', { bubbles: true })); };
    const rememberSelection = () => {
      const selection = window.getSelection();
      if (selection?.rangeCount && content.contains(selection.anchorNode)) savedRange = selection.getRangeAt(0).cloneRange();
    };
    const restoreSelection = () => {
      content.focus();
      if (savedRange) {
        const selection = window.getSelection();
        selection.removeAllRanges();
        selection.addRange(savedRange);
      }
    };

    content.addEventListener('keyup', rememberSelection);
    content.addEventListener('mouseup', rememberSelection);
    content.addEventListener('input', sync);
    content.addEventListener('paste', (event) => {
      event.preventDefault();
      document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
      sync();
    });
    wrapper.querySelectorAll('[data-description-command]').forEach((control) => {
      if (control.tagName === 'BUTTON') control.addEventListener('mousedown', (event) => event.preventDefault());
      if (control.tagName === 'BUTTON') control.addEventListener('click', () => {
        restoreSelection();
        document.execCommand(control.dataset.descriptionCommand, false, null);
        rememberSelection();
        sync();
      });
      if (control.tagName === 'SELECT') control.addEventListener('change', () => {
        if (!control.value) return;
        restoreSelection();
        document.execCommand(control.dataset.descriptionCommand, false, control.value);
        rememberSelection();
        sync();
      });
    });
    textarea.form?.addEventListener('submit', sync);
    sync();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize, { once: true });
  else initialize();
  document.addEventListener('admin:main-updated', initialize);
})();
