<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once '../config/database.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID invalide');
}

$id = (int) $_GET['id'];

$check = $pdo->prepare("
    SELECT COUNT(*) 
    FROM emprunter
    WHERE CodeEtudiant = :e
      AND DateRetour IS NULL
");
$check->execute([':e' => $id]);

if ($check->fetchColumn() > 0) {
    die("Impossible : étudiant avec emprunt actif.");
}

$sql = "DELETE FROM etudiant WHERE CodeEtudiant = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

// Redirection (même remarque que précédemment, on avance)
header('Location: index.php');
exit;
