<?php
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

<h1 class="text_student">Emprunts en cours</h1>
<div class="fade-zoom">
    <a href="ajouter.php" class="btn btn-primary mb-3">➕ Nouvel emprunt</a>
</div>

<table class="table table-hover align-middle table-bordered fade-zoom">
    <thead class="table-dark">
        <tr>
            <th>Étudiant</th>
            <th>Livre</th>
            <th>Date</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>


    <!-- 🔁 LA BOUCLE EST ICI -->
    <?php foreach ($emprunts as $em): ?>
        <tr>
            <td><?= htmlspecialchars($em['Nom'] . ' ' . $em['Prenom']) ?></td>
            <td><?= htmlspecialchars($em['Titre'] . ' — ' . $em['Auteur']) ?></td>
            <td><?= htmlspecialchars($em['DateEmprunt']) ?></td>

            <td class="foraction">
                <span class="badge bg-warning text-dark p-2">
                    En cours
                </span>
                <a href="retour.php?e=<?= $em['CodeEtudiant'] ?>&l=<?= $em['CodeLivre'] ?>" class="btn btn-outline-success btn-sm text-center"
                    onclick="return confirm('Confirmer le retour du livre ?');">
                    🔁 Retour
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<span class="d-block text-center">
    <a href="historique.php" class="text_student btn btn-outline-secondary my-3">
        📜 Historique des emprunts
    </a>
    </span>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>