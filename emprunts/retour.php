<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';

if (!isset($_GET['e'], $_GET['l'])) {
    header('Location: index.php');
    exit;
}

$codeEtudiant = (int) $_GET['e'];
$codeLivre = (int) $_GET['l'];

/**
 * Marquer l’emprunt comme retourné
 */
$stmt = $pdo->prepare("
    UPDATE emprunter
    SET DateRetour = CURDATE()
    WHERE CodeEtudiant = :e
      AND CodeLivre = :l
      AND DateRetour IS NULL
");

$stmt->execute([
    ':e' => $codeEtudiant,
    ':l' => $codeLivre
]);

header('Location: index.php');
exit;
