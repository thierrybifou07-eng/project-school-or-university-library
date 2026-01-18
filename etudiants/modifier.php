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

// =======================
// Récupération de l'étudiant
// =======================
$sql = "SELECT * FROM etudiant WHERE CodeEtudiant = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    die('Étudiant introuvable');
}

// =======================
// Traitement du formulaire
// =======================
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $classe = trim($_POST['classe'] ?? '');

    if ($nom === '' || $prenom === '') {
        $erreur = "Le nom et le prénom sont obligatoires.";
    } else {
        $sql = "UPDATE etudiant
                SET Nom = :nom,
                    Prenom = :prenom,
                    Adresse = :adresse,
                    Classe = :classe
                WHERE CodeEtudiant = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':adresse' => $adresse,
            ':classe' => $classe,
            ':id' => $id
        ]);
        set_flash('Étudiant modifié avec succès', 'success');
        header('Location: index.php');
        exit;
    }
}
?>


<h1>Modifier un étudiant</h1>

<?php if ($erreur): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <p>
        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['Nom']) ?>" required>
    </p>

    <p>
        <label>Prénom :</label><br>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['Prenom']) ?>" required>
    </p>

    <p>
        <label>Adresse :</label><br>
        <input type="text" name="adresse" value="<?= htmlspecialchars($etudiant['Adresse']) ?>">
    </p>

    <p>
        <label>Classe :</label><br>
        <input type="text" name="classe" value="<?= htmlspecialchars($etudiant['Classe']) ?>">
    </p>

    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
