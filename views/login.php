<?php

function auth($username, $password) {
    global $db;
    
    $userResult = $db->query("SELECT id, password FROM users WHERE username = '$username'");
    if ($userResult->num_rows === 0) {
        return false;
    }

    $user = $db->fetch_assoc($userResult);
    if (!password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user_id'] = $user['id'];
    return true;
}

if ($user) {
    header('Location: /');
    exit;
}

$isError = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (auth($login, $password)) {
        header('Location: /');
        exit;
    }
    
    $isError = true;
}

class LoginView extends BaseView {
    public function main() {
        global $isError;
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="h5 mb-3 text-center">Logowanie</h1>

                            <form id="loginForm" method="post" action="/login" novalidate>
                                <div class="mb-3">
                                    <label for="login" class="form-label">Login</label>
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
                                
                                <?php if ($isError): ?>
                                    <div class="alert alert-danger" role="alert">
                                        Podane dane są nieprawidłowe. Spróbuj ponownie.
                                    </div>
                                <?php endif; ?>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Zaloguj się</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <p class="text-center text-muted mt-3 small">
                        Nie masz jeszcze konta? <a href="/register">Zarejestruj się</a>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }

    public function scripts() {
        return ['login'];
    }
}
