<?php
function renderError($errstr) {
    ?>
    <!-- Wystąpił błąd -->
    <!-- Treść błędu: <?= htmlspecialchars($errstr) ?> -->
    <!DOCTYPE html>
    <html lang="pl" class="h-100">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PAI | 103365</title>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    </head>
    <body class="d-grid h-100 align-content-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="h5 mb-3 text-center">Wystąpił błąd</h1>
                            <p class="text-center text-muted mb-0">
                            <?php switch ($errstr) {
                                case 'VIEW_LOAD':
                                    echo 'Nie można załadować widoku.';
                                    break;
                                case 'USER_FETCH':
                                    echo 'Nie można pobrać danych użytkownika.';
                                    break;
                                case 'DB_CONNECT':
                                    echo 'Nie można połączyć się z bazą danych.';
                                    break;
                                default:
                                    echo 'Wystąpił nieoczekiwany błąd.';
                            }
                            ?>
                            <br />Prosimy spróbować ponownie później.</p>
                            <div class="d-grid mt-4">
                                <a href="/" class="btn btn-primary">Powrót do strony głównej</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
