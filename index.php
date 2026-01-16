<?php
require_once __DIR__ . '/auth/auth_check.php';
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/partials/header.php';
?>

<h1>Projet Biblio OK</h1>

<ul>
    <li><a href="<?= BASE_URL ?>/etudiants/index.php">Étudiants</a></li>
    <li><a href="<?= BASE_URL ?>/livres/index.php">Livres</a></li>
    <li><a href="<?= BASE_URL ?>/emprunts/index.php">Emprunts</a></li>
</ul>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
