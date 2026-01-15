<?php require_once __DIR__ . '/../config/bootstrap.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Biblio</title>

    <link href="<?= BASE_URL ?>/partials/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <?php if (!empty($_SESSION['user'])): ?>
            <span class="navbar-text text-light me-3">
                👤 <?= htmlspecialchars($_SESSION['user']['username']) ?>
            </span>
            <a class="nav-link" href="<?= BASE_URL ?>/auth/logout.php">Déconnexion</a>
        <?php else: ?>
            <a class="nav-link" href="<?= BASE_URL ?>/auth/login.php">Connexion</a>
        <?php endif; ?>



        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/">📚 Bibliothèque📖</a>
            <div class="navbar-nav">
                <a class="nav-link" href="<?= BASE_URL ?>/etudiants/index.php">Étudiants</a>
                <a class="nav-link" href="<?= BASE_URL ?>/livres/index.php">Livres</a>
                <a class="nav-link" href="<?= BASE_URL ?>/emprunts/index.php">Emprunts</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">