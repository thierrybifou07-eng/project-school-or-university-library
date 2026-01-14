<?php
require_once '../config/database.php';

$sql = "
SELECT 
    em.CodeEtudiant,
    em.CodeLivre,
    e.Nom,
    e.Prenom,
    l.Titre,
    l.Auteur,
    em.DateEmprunt
FROM emprunter em
JOIN etudiant e ON em.CodeEtudiant = e.CodeEtudiant
JOIN livre l ON em.CodeLivre = l.CodeLivre
ORDER BY em.DateEmprunt DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$emprunts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emprunts</title>
</head>
<body>

<h1>Emprunts en cours</h1>

<a href="ajouter.php">➕ Nouvel emprunt</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Étudiant</th>
        <th>Livre</th>
        <th>Date d’emprunt</th>
        <th>Action</th>
    </tr>

    <!-- 🔁 LA BOUCLE EST ICI -->
    <?php foreach ($emprunts as $em): ?>
        <tr>
            <td><?= htmlspecialchars($em['Nom'] . ' ' . $em['Prenom']) ?></td>
            <td><?= htmlspecialchars($em['Titre'] . ' — ' . $em['Auteur']) ?></td>
            <td><?= htmlspecialchars($em['DateEmprunt']) ?></td>
            <td>
                <a href="retour.php?e=<?= $em['CodeEtudiant'] ?>&l=<?= $em['CodeLivre'] ?>"
                   onclick="return confirm('Confirmer le retour du livre ?');">
                   🔁 Retour
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
