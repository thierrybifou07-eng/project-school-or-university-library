<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../partials/header.php';

?>

<h1 class="text_student">Liste des étudiants</h1>

<div class="fade-zoom">
<a href="ajouter.php" class="btn btn-primary mb-3">➕ Ajouter un étudiant</a>
</div>

<?php
// Récupération des étudiants
$sql = "SELECT * FROM etudiant ORDER BY Nom, Prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$etudiants = $stmt->fetchAll();
?>
<!-- CONTENU HTML DE LA PAGE UNIQUEMENT -->


    <table class="table align-middle table-hover table-bordered align-middle fade-down">

        <thead class="table-dark">


            <th>Code</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Adresse</th>
            <th>Classe</th>
            <th class="text-center">Actions</th>
        </thead>




        <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= htmlspecialchars($etudiant['CodeEtudiant']) ?></td>
                <td><?= htmlspecialchars($etudiant['Nom']) ?></td>
                <td><?= htmlspecialchars($etudiant['Prenom']) ?></td>
                <td><?= htmlspecialchars($etudiant['Adresse']) ?></td>
                <td><?= htmlspecialchars($etudiant['Classe']) ?></td>
                <td class="foraction">
                    <a href="modifier.php?id=<?= $etudiant['CodeEtudiant'] ?>" class="btn btn-outline-warning btn-sm me-2 ">✏️ Modifier</a>

                    <a href="supprimer.php?id=<?= $etudiant['CodeEtudiant'] ?>"
                        onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');" class="btn btn-outline-danger btn-sm">
                        🗑️ Supprimer
                    </a>
                </td>

                </td>
            </tr>

        <?php endforeach; ?>

    </table>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>