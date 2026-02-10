document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registerForm');
  if (!form) return;

  const { clearAlerts, showAlert } = window.validationHelpers;

  form.addEventListener('submit', (e) => {
    clearAlerts();
    const username = form.querySelector('[name="username"]').value.trim();
    const password = form.querySelector('[name="password"]').value.trim();
    const rodo = form.querySelector('[name="rodo"]');
    const rodoChecked = rodo && rodo.checked;

    if (!username) {
      e.preventDefault();
      showAlert(form, 'danger', 'Nazwa użytkownika jest wymagana.');
      return;
    }
    if (username.length > 16) {
      e.preventDefault();
      showAlert(form, 'danger', 'Nazwa użytkownika nie może być dłuższa niż 16 znaków.');
      return;
    }
    if (!password) {
      e.preventDefault();
      showAlert(form, 'danger', 'Hasło jest wymagane.');
      return;
    }
    if (password.length < 6) {
      e.preventDefault();
      showAlert(form, 'danger', 'Hasło musi mieć co najmniej 6 znaków.');
      return;
    }
    if (!rodoChecked) {
      e.preventDefault();
      showAlert(form, 'danger', 'Musisz zaakceptować politykę prywatności.');
      return;
    }
  });
});
