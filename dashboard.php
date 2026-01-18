<?php
require_once __DIR__ . '/config/bootstrap.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/partials/public_header.php';
?>

<div class="dashboard-hero">

    <div class="dashboard-overlay">
        <h1 class="dashboard-title"><strong>BIBLIOTHEQUE</strong></h1>
        <p class="dashboard-subtitle">
            Gestion moderne de bibliothèque universitaire
        </p>

        <div class="dashboard-actions">
            <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-primary btn-lg me-3">
                Se connecter
            </a>
            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-outline-light btn-lg">
                S’inscrire
            </a>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
