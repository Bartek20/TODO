document.addEventListener('DOMContentLoaded', () => {
  const changeForm = document.getElementById('changePasswordForm');
  const deleteForm = document.getElementById('deleteAccountForm');

  const { clearAlerts, showAlert } = window.validationHelpers;

  if (changeForm) {
    changeForm.addEventListener('submit', (e) => {
      clearAlerts(changeForm);
      const current = changeForm.querySelector('[name="current_password"]').value.trim();
      const nw = changeForm.querySelector('[name="new_password"]').value.trim();
      const confirm = changeForm.querySelector('[name="confirm_password"]').value.trim();

      if (!current || !nw || !confirm) {
        e.preventDefault();
        showAlert(changeForm, 'danger', 'Wszystkie pola są wymagane.');
        return;
      }
      if (nw.length < 6) {
        e.preventDefault();
        showAlert(changeForm, 'danger', 'Hasło musi mieć co najmniej 6 znaków.');
        return;
      }
      if (nw !== confirm) {
        e.preventDefault();
        showAlert(changeForm, 'danger', 'Nowe hasła muszą być identyczne.');
        return;
      }
    });
  }

  if (deleteForm) {
    deleteForm.addEventListener('submit', (e) => {
      clearAlerts(deleteForm);
      const current = deleteForm.querySelector('[name="current_password_delete"]').value.trim();
      if (!current) {
        e.preventDefault();
        showAlert(deleteForm, 'danger', 'Podaj aktualne hasło, aby usunąć konto.');
        return;
      }
      // show confirm dialog in JS
      if (!window.confirm('Czy na pewno chcesz usunąć konto? To działanie jest nieodwracalne.')) {
        e.preventDefault();
        return;
      }
    });
  }
});
