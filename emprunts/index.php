<?php
require_once '../config/database.php';

$sql = "
SELECT 
    e.Nom, e.Prenom,
    l.Titre, l.Auteur,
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
    <th>Action</th>

<tr>
    <th>Étudiant</th>
    <th>Livre</th>
    <th>Date</th>
</tr>

<?php foreach ($emprunts as $em): ?>
<tr>
    <td><?= htmlspecialchars($em['Nom'].' '.$em['Prenom']) ?></td>
    <td><?= htmlspecialchars($em['Titre'].' — '.$em['Auteur']) ?></td>
    <td><?= htmlspecialchars($em['DateEmprunt']) ?></td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
