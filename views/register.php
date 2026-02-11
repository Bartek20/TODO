<?php

function register_user($username, $password) {
    global $db;

    $username = $db->escape_string($username);

    if (empty($username) || empty($password)) {
        return ['success' => false, 'message' => 'Nazwa użytkownika i hasło są wymagane'];
    }

    $checkUser = $db->query("SELECT id FROM users WHERE username = '$username'");
    if ($checkUser->num_rows > 0) {
        return ['success' => false, 'message' => 'Nazwa użytkownika jest już zajęta'];
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $insert = "INSERT INTO users (username, password) VALUES ('$username', '$hashed')";
    if (!$db->query($insert)) {
        return ['success' => false, 'message' => 'Błąd serwera: ' . $db->error()];
    }

    $id = $db->insert_id();
    $_SESSION['user_id'] = $id;
    return ['success' => true];
}

if ($user) {
    header('Location: /');
    exit;
}

$isError = false;
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $rodo = isset($_POST['rodo']);

    if (strlen($login) > 16) {
        $isError = true;
        $errorMsg = 'Nazwa użytkownika nie może być dłuższa niż 16 znaków';
    } else if (!$rodo) {
        $isError = true;
        $errorMsg = 'Musisz zaakceptować politykę prywatności';
    } else {
        $res = register_user($login, $password);
        if ($res['success']) {
            header('Location: /');
            exit;
    }

        $isError = true;
        $errorMsg = $res['message'] ?? 'Nieznany błąd';
    }
}

class RegisterView extends BaseView {
    public function main() {
        global $isError, $errorMsg;
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="h5 mb-3 text-center">Rejestracja</h1>

                            <form id="registerForm" method="post" action="/register" novalidate>
                                <div class="mb-3">
                                    <label for="username" class="form-label">Login</label>
                                    <input
                                        type="text"
                                        id="username"
                                        name="username"
                                        class="form-control"
                                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                        required
                                        autofocus
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Hasło</label>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        required
                                    >
                                </div>

                                <!-- Rodo -->
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="rodo" name="rodo" required>
                                    <label class="form-check-label" for="rodo">Akceptuję politykę prywatności</label>
                                </div>

                                <?php if ($isError): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?= htmlspecialchars($errorMsg) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Zarejestruj się</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <p class="text-center text-muted mt-3 small">
                        Masz już konto? <a href="/login">Zaloguj się</a>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }

    public function scripts() {
        return ['register'];
    }
}
