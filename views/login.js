document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');
  if (!form) return;

  const { clearAlerts, showAlert } = window.validationHelpers;

  form.addEventListener('submit', (e) => {
    clearAlerts();
    const username = form.querySelector('[name="username"]').value.trim();
    const password = form.querySelector('[name="password"]').value.trim();

    if (!username) {
      e.preventDefault();
      showAlert(form, 'danger', 'Login jest wymagany.');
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
  });
});
