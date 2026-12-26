(() => {
  const form = document.querySelector('[data-role-permission-form]');
  if (!form) return;

  const permissions = [...form.querySelectorAll('input[name="permissions[]"]')];
  const count = form.querySelector('[data-permission-count]');
  const updateCount = () => {
    const selected = permissions.filter((permission) => permission.checked).length;
    count.textContent = `${selected} of ${permissions.length} selected`;
  };

  form.querySelectorAll('[data-permission-select]').forEach((button) => {
    button.addEventListener('click', () => {
      const selection = button.dataset.permissionSelect;
      permissions.forEach((permission) => {
        permission.checked = selection === 'all' || (selection === 'view' && permission.dataset.permissionAction === 'view');
      });
      updateCount();
    });
  });
  permissions.forEach((permission) => permission.addEventListener('change', updateCount));
  updateCount();
})();
