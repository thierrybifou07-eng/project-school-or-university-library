<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/auth/auth_check.php';
require_once __DIR__ . '/partials/header.php';
?>

<h1 class="mb-4">📚 Library Localhost Academic</h1>

<p class="text-muted">
    Bienvenue <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong>,
    gérez facilement les étudiants, les livres et les emprunts.
</p>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">👨‍🎓 Étudiants</h5>
                <p class="card-text">Gestion des étudiants inscrits</p>
                <a href="<?= BASE_URL ?>/etudiants/index.php" class="btn btn-primary">
                    Accéder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">📘 Livres</h5>
                <p class="card-text">Catalogue des livres</p>
                <a href="<?= BASE_URL ?>/livres/index.php" class="btn btn-success">
                    Accéder
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">🔁 Emprunts</h5>
                <p class="card-text">Suivi des emprunts en cours</p>
                <a href="<?= BASE_URL ?>/emprunts/index.php" class="btn btn-warning">
                    Accéder
                </a>
            </div>
        </div>
    </div>

</div>


<?php require_once __DIR__ . '/partials/footer.php'; ?>
