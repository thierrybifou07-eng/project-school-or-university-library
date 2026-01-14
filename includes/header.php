<?php
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Biblio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_URL ?>/">📚 Biblio</a>
    <div class="navbar-nav">
      <a class="nav-link" href="<?= BASE_URL ?>/etudiants/index.php">Étudiants</a>
      <a class="nav-link" href="<?= BASE_URL ?>/livres/index.php">Livres</a>
      <a class="nav-link" href="<?= BASE_URL ?>/emprunts/index.php">Emprunts</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
