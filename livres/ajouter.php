<?php
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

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

        set_flash('Livre ajouté avec succès', 'success');
        header('Location: index.php');
        exit;
    }
}
?>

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

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
