<?php
require_once '../config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $dateEdition = $_POST['date_edition'] ?? null;

    if ($titre === '' || $auteur === '') {
        $erreur = "Le titre et l'auteur sont obligatoires.";
    } else {
        $sql = "INSERT INTO livre (Titre, Auteur, DateEdition)
                VALUES (:titre, :auteur, :dateEdition)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':dateEdition' => $dateEdition
        ]);

        // Redirection volontairement simple (on s'en fout pour l’instant)
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
</head>
<body>

<h1>Ajouter un livre</h1>

<?php if ($erreur): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label>Titre :</label><br>
        <input type="text" name="titre" required>
    </p>

    <p>
        <label>Auteur :</label><br>
        <input type="text" name="auteur" required>
    </p>

    <p>
        <label>Date d'édition :</label><br>
        <input type="date" name="date_edition">
    </p>

    <button type="submit">Enregistrer</button>
    <a href="index.php">Annuler</a>
</form>

</body>
</html>
