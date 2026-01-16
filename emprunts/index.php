<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';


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
WHERE em.DateRetour IS NULL
ORDER BY em.DateEmprunt DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$emprunts = $stmt->fetchAll();
?>

<h1>Emprunts en cours</h1>

<a href="ajouter.php" class="btn btn-primary mb-3">➕ Nouvel emprunt</a>

<table class="table table-bordered">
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
                <a href="retour.php?e=<?= $em['CodeEtudiant'] ?>&l=<?= $em['CodeLivre'] ?>" class="btn btn-success mb-3"
                   onclick="return confirm('Confirmer le retour du livre ?');">
                   🔁 Retour
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

