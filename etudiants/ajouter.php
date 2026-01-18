<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../partials/header.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}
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

        set_flash('Étudiant ajouté avec succès', 'success');
        header('Location: index.php');
        exit;
    }
}
?>

<h1>Ajouter un étudiant</h1>

<?php if ($erreur): ?>
    <p class="text-danger"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" type="text" name="nom" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input class="form-control" type="text" name="prenom" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Adresse</label>
        <input class="form-control" type="text" name="adresse">
    </div>

    <div class="mb-3">
        <label class="form-label">Classe</label>
        <input class="form-control" type="text" name="classe">
    </div>

    <button class="btn btn-success">Enregistrer</button>
    <a class="btn btn-secondary" href="index.php">Annuler</a>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
