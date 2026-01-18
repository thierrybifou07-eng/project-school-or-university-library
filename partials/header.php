<?php require_once __DIR__ . '/../config/bootstrap.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}
 ?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>biblio</title>

  <link href="<?= BASE_URL ?>/partials/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/app.css" rel="stylesheet">

</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show">
          <?= $_SESSION['flash']['message'] ?>
          <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
      <?php endif; ?>

      <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/">
        Bibliothèque
      </a>

      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/etudiants/index.php">Étudiants</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/livres/index.php">Livres</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/emprunts/index.php">Emprunts</a>
          </li>
        </ul>        <?php if (isset($_SESSION['user'])): ?>
          <span class="text-light me-3">
            👤<?= htmlspecialchars($_SESSION['user']['username']) ?>
          </span>

        <?php endif; ?>
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-light btn-sm">
          Accueil
        </a>

                  <a class="btn btn-outline-danger btn-sm mx-3"href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
            Déconnexion
          </a>
      </div>
    </div>
  </nav>

  <div id="page-content" class="container mt-4">
    <?php if (!empty($_SESSION['flash_error'])): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>