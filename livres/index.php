<?php
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';

// Récupération des livres
$sql = "SELECT * FROM livre ORDER BY Titre";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$livres = $stmt->fetchAll();
?>

<h1 class="text_student">Liste des livres</h1>
<div class="fade-zoom">
<a href="ajouter.php" class="btn btn-primary mb-3">➕ Ajouter un livre</a>
</div>
<table class="table table-hover align-middle fadeUp table-bordered">
    <thead class="table-dark">
        <th>Code</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Date d'édition</th>
        <th class="text-center">Actions</th>
    </thead>

    <?php foreach ($livres as $livre): ?>
        <tr>
            <td><?= htmlspecialchars($livre['CodeLivre']) ?></td>
            <td><?= htmlspecialchars($livre['Titre']) ?></td>
            <td><?= htmlspecialchars($livre['Auteur']) ?></td>
            <td><?= htmlspecialchars($livre['DateEdition']) ?></td>
            <td class="foraction">
                <a href="modifier.php?id=<?= $livre['CodeLivre'] ?>" class="btn btn-outline-warning btn-sm me-2">✏️ Modifier</a>
                
                <a href="supprimer.php?id=<?= $livre['CodeLivre'] ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer ce livre ?');" class="btn btn-outline-danger btn-sm">
                   🗑️ Supprimer
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
