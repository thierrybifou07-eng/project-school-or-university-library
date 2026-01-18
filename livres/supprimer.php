<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/database.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID invalide');
}

$id = (int) $_GET['id'];

$check = $pdo->prepare("
    SELECT COUNT(*) 
    FROM emprunter
    WHERE CodeLivre = :l
      AND DateRetour IS NULL
");
$check->execute([':l' => $id]);

if ($check->fetchColumn() > 0) {
    die("Impossible : livre actuellement emprunté.");
}


$sql = "DELETE FROM livre WHERE CodeLivre = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
set_flash('Livre supprimé', 'success');
header('Location: index.php');
exit;
