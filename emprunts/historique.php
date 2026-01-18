<?php
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$sql = "
SELECT 
    e.Nom,
    e.Prenom,
    l.Titre,
    l.Auteur,
    em.DateEmprunt,
    em.DateRetour
FROM emprunter em
JOIN etudiant e ON em.CodeEtudiant = e.CodeEtudiant
JOIN livre l ON em.CodeLivre = l.CodeLivre
ORDER BY em.DateEmprunt DESC
";

$stmt = $pdo->query($sql);
$emprunts = $stmt->fetchAll();
?>

<h1 class="text_student mb-4">📚 Historique des emprunts</h1>

<table class="table table-hover align-middle fadeUp">
    <thead class="table-dark">
        <tr>
            <th>Étudiant</th>
            <th>Livre</th>
            <th>Date d'emprunt</th>
            <th>Date de retour</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($emprunts as $em): ?>
            <tr class="fade-up">
                <td><?= htmlspecialchars($em['Nom'].' '.$em['Prenom']) ?></td>
                <td><?= htmlspecialchars($em['Titre'].' — '.$em['Auteur']) ?></td>
                <td><?= htmlspecialchars($em['DateEmprunt']) ?></td>
                <td>
                    <?= $em['DateRetour'] 
                        ? htmlspecialchars($em['DateRetour']) 
                        : '<span class="text-muted">—</span>' ?>
                </td>
                <td>
                    <?php if ($em['DateRetour'] === null): ?>
                        <span class="badge bg-warning text-dark">En cours</span>
                    <?php else: ?>
                        <span class="badge bg-success">Retourné</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
