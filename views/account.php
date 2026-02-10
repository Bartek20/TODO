<?php

if (!$user) {
    header('Location: /login');
    exit;
}

$messages = [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $hashed = $user['password'];
    switch ($action) {
        case 'change_password':
            $password = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (empty($password) || empty($new) || empty($confirm)) {
                $errors[] = 'Wszystkie pola są wymagane.';
                break;
            }
            if ($new !== $confirm) {
                $errors[] = 'Nowe hasła nie są takie same.';
                break;
            }
            if (!password_verify($password, $hashed)) {
                $errors[] = 'Błędne aktualne hasło.';
                break;
            }
            if (strlen($new) < 6) {
                $errors[] = 'Hasło musi mieć co najmniej 6 znaków.';
                break;
            }
            
            $newHashed = password_hash($new, PASSWORD_BCRYPT);
            $safe = $db->escape_string($newHashed);
            $db->query("UPDATE users SET password = '$safe' WHERE id = '{$user['id']}'");
            $messages[] = 'Hasło zostało zmienione.';
            break;
        case 'delete_account':
            $current = $_POST['current_password_delete'] ?? '';
            if (empty($current)) {
                $errors[] = 'Podaj aktualne hasło, aby usunąć konto.';
                break;
            }
            if (!password_verify($current, $hashed)) {
                $errors[] = 'Błędne hasło.';
                break;
            }

            $db->query("DELETE FROM users WHERE id = '{$user['id']}'");
            session_destroy();
            header('Location: /');
            exit;
    }
}

class AccountView extends BaseView {
    public function main() {
        global $user, $messages, $errors;
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <h3 class="h5">Konto użytkownika</h3>
                            <p class="text-muted mb-0">Zalogowany jako <strong><?php echo $user['username']; ?></strong></p>
                        </div>
                    </div>

                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $m): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($m); ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <?php foreach ($errors as $e): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <h4 class="h6">Zmień hasło</h4>
                            <form id="changePasswordForm" method="post" action="/account" novalidate>
                                <input type="hidden" name="action" value="change_password">
                                <div class="mb-3">
                                    <label class="form-label">Aktualne hasło</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nowe hasło</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Powtórz nowe hasło</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-primary" type="submit">Zmień hasło</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow-sm border-danger">
                        <div class="card-body">
                            <h4 class="h6 text-danger">Usuń konto</h4>
                            <p class="text-muted small">Usunięcie konta spowoduje trwałe usunięcie wszystkich Twoich zadań.</p>
                            <form id="deleteAccountForm" method="post" action="/account" novalidate>
                                <input type="hidden" name="action" value="delete_account">
                                <div class="mb-3">
                                    <label class="form-label">Wprowadź aktualne hasło, aby potwierdzić</label>
                                    <input type="password" name="current_password_delete" class="form-control" required>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-danger" type="submit">Usuń konto</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="/logout" class="btn btn-outline-secondary">Wyloguj się</a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    public function scripts() {
        return ['account'];
    }
}