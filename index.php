<?php

set_error_handler(function ($errno, $errstr, $errfile, $errline) {
    require_once __DIR__ . '/views/error.php';
    renderError($errstr);
    exit;
}, E_ALL);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/views/base.php';

session_start();

$db = new Database();
try {
    $db->connect();
} catch (\Throwable $th) {
    trigger_error('DB_CONNECT');
}

function getAuthorizedUser() {
    global $db;

    if (!array_key_exists('user_id', $_SESSION) || !is_numeric($_SESSION['user_id'])) {
        return null;
    }
    $user = $_SESSION['user_id'];
    $userResult = $db->query("SELECT id, username, password FROM users WHERE id = '$user'");
    return $db->fetch_assoc($userResult);
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
try {
    $user = getAuthorizedUser();
} catch (\Throwable $th) {
    trigger_error('USER_FETCH');
}

$VIEWS = [
    '/' => $user ? 'todos' : 'nouser',
    '/login' => 'login',
    '/logout' => 'logout',
    '/register' => 'register',
    '/avatar' => 'avatar',
    '/account' => 'account',
];

// 404
if (!array_key_exists($path, $VIEWS)) {
	header('Location: /', true, 302);
	exit;
}

// Render
$view = $VIEWS[$path];

try {
    require_once './views/' . $view . '.php';
    $className = ucfirst($view) . 'View';
    $view = new $className();
} catch (\Throwable $th) {
    trigger_error('VIEW_LOAD');
}

?>

<!DOCTYPE html>
<html lang="pl" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAI | 103365</title>
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preload" href="/logo.png" as="image">
    <?php if ($user && $path !== '/logout'): ?>
        <link rel="preload" href="/avatar" as="image">
    <?php endif; ?>
</head>
<body class="d-grid h-100">
    <header class="d-flex justify-content-between align-items-center p-3 gap-3 sticky-top border-bottom">
        <nav class="navbar w-100 p-0" aria-label="Nawigacja użytkownika" id="pageNav">
            <div class="container-fluid justify-content-between align-items-center row-gap-1 p-0">
                <div class="d-flex align-items-center">
                    <?php if ($view->hasSidebar): ?>
                    <a href="#appAside" id="asideToggle" class="btn btn-outline-secondary d-md-none me-2" data-bs-toggle="offcanvas" data-bs-target="#appAside" aria-controls="appAside" aria-label="Otwórz menu"><i class="bi bi-list" aria-hidden="true"></i></a>
                    <?php endif; ?>
                    <a href="/" class="navbar-brand text-decoration-none d-flex gap-2 align-items-center fs-4 fw-normal text-dark">
                        <img class="logo" src="/logo.png" alt="" height="32" width="40">
                        <span>TODO</span>
                    </a>
                </div>
                <div class="header-nav navbar-nav flex-row flex-wrap justify-content-center align-items-center gap-1">
                    <?php if ($path !== '/logout'): ?>
                        <a class="text-decoration-none px-2 py-1 text-dark" href="<?php echo $user ? '/account' : '/login'; ?>">
                            <?php if ($user): ?>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="/avatar" alt="Avatar użytkownika <?php echo htmlspecialchars($user['username']); ?>" width="32" height="32" class="rounded-circle" style="padding: 2px">
                                    <span><?php echo htmlspecialchars($user['username']); ?></span>
                                </div>
                            <?php else: ?>
                                Zaloguj się
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                    <a class="text-decoration-none px-2 py-1 text-dark" href="https://github.com/Bartek20/TODO" target="_blank" rel="noopener noreferrer">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-github" aria-hidden="true" style="font-size: 1.5rem"></i>
                            <span>Github</span>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
    </header>
    <div class="sidebar-container d-grid h-100<?php echo $view->hasSidebar ? ' has-aside' : ''; ?>">
        <?php if ($view->hasSidebar): ?>
            <aside class="offcanvas-md offcanvas-start" id="appAside" aria-label="Menu aplikacji">
                <div class="offcanvas-header">
                    <a href="#asideToggle" class="btn-close text-reset" data-bs-dismiss="offcanvas" data-bs-target="#appAside" aria-label="Zamknij menu"></a>
                </div>
                <div class="offcanvas-body p-3 border-end h-100">
                    <?php $view->sidebar(); ?>
                </div>
            </aside>
        <?php endif; ?>
        <div class="d-grid overflow-auto">
            <main>
                <div class="py-3 container">
                    <?php $view->main(); ?>
                </div>
            </main>
            <footer class="text-center px-4 py-3 fs-6 fw-bold border-top">Bartłomiej Radoń 103365</footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="/script.js"></script>
    <script src="/views/validation.js"></script>
    <?php
        foreach ($view->scripts() as $script) {
            echo '<script src="/views/' . $script . '.js"></script>';
        }
    ?>
</body>
</html>

<?php
$db->close();