<?php
require_once '../config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $classe = trim($_POST['classe'] ?? '');

    if ($nom === '' || $prenom === '') {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        $sql = "INSERT INTO etudiant (Nom, Prenom, Adresse, Classe)
                VALUES (:nom, :prenom, :adresse, :classe)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':adresse' => $adresse,
            ':classe' => $classe
        ]);

        // Redirection après succès (bonne pratique)
        header('Location: index.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
</head>

<body>

    <h1>Ajouter un étudiant</h1>

    <?php if ($erreur): ?>
        <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="ajouter.php">

        <p>
            <label>Nom :</label><br>
            <input type="text" name="nom" required>
        </p>

        <p>
            <label>Prénom :</label><br>
            <input type="text" name="prenom" required>
        </p>

        <p>
            <label>Adresse :</label><br>
            <input type="text" name="adresse">
        </p>

        <p>
            <label>Classe :</label><br>
            <input type="text" name="classe">
        </p>

        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>

</body>

</html>