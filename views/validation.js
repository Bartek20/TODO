// Shared validation helpers for account/login/register forms
(function () {
  function clearAlerts(form) {
    if (!form) return;
    const old = form.querySelector('.account-validation-alert');
    if (old) old.remove();
  }

  function showAlert(form, type, text) {
    if (!form) return;
    clearAlerts(form);
    const div = document.createElement('div');
    div.className = 'alert account-validation-alert alert-' + (type || 'danger') + ' mb-3';
    div.role = 'alert';
    div.textContent = text;
    form.insertBefore(div, form.querySelector('.d-grid'));
    window.scrollTo({ top: form.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' });
  }

  window.validationHelpers = {
    clearAlerts: clearAlerts,
    showAlert: showAlert
  };
})();
