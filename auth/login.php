<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../partials/public_header.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM utilisateur WHERE nom_utilisateur = ?"
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['nom_utilisateur']
        ];

        set_flash('Connexion réussie', 'success');
        header('Location: ' . BASE_URL . '/');
        exit;
    } else {
        $erreur = "Identifiants incorrects";
    }
}
?>

<h1>Connexion</h1>

<?php if ($erreur): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<form method="post" class="col-md-4">
    <div class="mb-3">
        <label class="form-label">Nom d’utilisateur</label>
        <input class="form-control" name="username" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input class="form-control" type="password" name="password" required>
    </div>

    <button class="btn btn-primary">Se connecter</button>
</form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
