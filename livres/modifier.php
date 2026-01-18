<?php
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID invalide');
}

$id = (int) $_GET['id'];

// Charger le livre
$sql = "SELECT * FROM livre WHERE CodeLivre = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$livre = $stmt->fetch();

if (!$livre) {
    die('Livre introuvable');
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $dateEdition = $_POST['date_edition'] ?? null;

    if ($titre === '' || $auteur === '') {
        $erreur = "Le titre et l'auteur sont obligatoires.";
    } else {
        $sql = "UPDATE livre
                SET Titre = :titre,
                    Auteur = :auteur,
                    DateEdition = :dateEdition
                WHERE CodeLivre = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':dateEdition' => $dateEdition,
            ':id' => $id
        ]);

        set_flash('Livre modifié avec succès', 'success');
        header('Location: index.php');
        exit;
    }
}
?>

<h1>Modifier un livre</h1>

<?php if ($erreur): ?>
<p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label>Titre :</label><br>
        <input type="text" name="titre" value="<?= htmlspecialchars($livre['Titre']) ?>" required>
    </p>
    <p>
        <label>Auteur :</label><br>
        <input type="text" name="auteur" value="<?= htmlspecialchars($livre['Auteur']) ?>" required>
    </p>
    <p>
        <label>Date d'édition :</label><br>
        <input type="date" name="date_edition" value="<?= htmlspecialchars($livre['DateEdition']) ?>">
    </p>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

