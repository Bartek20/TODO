<?php
class NouserView extends BaseView {
    public function main() {
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h1 class="h3 mb-3">Witaj w aplikacji TODO</h1>
                    <p class="lead">Aby korzystać z tej aplikacji musisz się zalogować.</p>
                    <p>
                        <a class="btn btn-primary" href="/login">Przejdź do logowania</a>
                    </p>
                    <hr>
                    <p class="text-muted small">Zaloguj się aby zobaczyć i zarządzać swoimi zadaniami.</p>
                </div>
            </div>
        </div>
        <?php
    }
}
