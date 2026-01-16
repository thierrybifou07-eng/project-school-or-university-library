<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';


// Récupération des livres
$sql = "SELECT * FROM livre ORDER BY Titre";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$livres = $stmt->fetchAll();
?>

<h1>Liste des livres</h1>

<a href="ajouter.php" class="btn btn-primary mb-3">➕ Ajouter un livre</a>

<table class="table table-hover align-middle">
    <thead class="table-dark">
        <th>Code</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Date d'édition</th>
        <th class="text-end">Actions</th>
    </thead>

    <?php foreach ($livres as $livre): ?>
        <tr>
            <td><?= htmlspecialchars($livre['CodeLivre']) ?></td>
            <td><?= htmlspecialchars($livre['Titre']) ?></td>
            <td><?= htmlspecialchars($livre['Auteur']) ?></td>
            <td><?= htmlspecialchars($livre['DateEdition']) ?></td>
            <td>
                <a href="modifier.php?id=<?= $livre['CodeLivre'] ?>" class="btn btn-warning mx-3">✏️ Modifier</a>
                
                <a href="supprimer.php?id=<?= $livre['CodeLivre'] ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer ce livre ?');" class="btn btn-danger m-2">
                   🗑️ Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
