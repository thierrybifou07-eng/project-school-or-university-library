<?php
require_once '../config/database.php';

// Récupération des livres
$sql = "SELECT * FROM livre ORDER BY Titre";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$livres = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livres</title>
</head>
<body>

<h1>Liste des livres</h1>

<a href="ajouter.php">➕ Ajouter un livre</a>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Code</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Date d'édition</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($livres as $livre): ?>
        <tr>
            <td><?= htmlspecialchars($livre['CodeLivre']) ?></td>
            <td><?= htmlspecialchars($livre['Titre']) ?></td>
            <td><?= htmlspecialchars($livre['Auteur']) ?></td>
            <td><?= htmlspecialchars($livre['DateEdition']) ?></td>
            <td>
                <a href="modifier.php?id=<?= $livre['CodeLivre'] ?>">✏️ Modifier</a>
                |
                <a href="supprimer.php?id=<?= $livre['CodeLivre'] ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer ce livre ?');">
                   🗑️ Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
git 