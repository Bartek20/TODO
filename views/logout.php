<?php
session_destroy();

header('Refresh: 5; url=/');

class LogoutView extends BaseView {
    public function main() {
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 text-center">
                    <h1 class="h5 mb-3">Wylogowano pomyślnie</h1>
                    <p class="text-muted mb-0">Za chwilę zostaniesz przekierowany na stronę główną...</p>
                </div>
            </div>
        </div>
        <?php
    }
}

?>
