<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../partials/public_header.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO utilisateur (nom_utilisateur, mot_de_passe)
            VALUES (:u, :p)
        ");
        $stmt->execute([
            ':u' => $username,
            ':p' => $hash
        ]);

        set_flash('Compte créé — vous pouvez vous connecter', 'success');
        header('Location: login.php');
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg p-4">
            <h3 class="text-center mb-4">Inscription</h3>

            <?php if ($erreur): ?>
                <div class="alert alert-danger"><?= $erreur ?></div>
            <?php endif; ?>

            <form method="post">
                <input class="form-control mb-3" name="username" placeholder="Nom d'utilisateur" required>
                <input type="password" class="form-control mb-3" name="password" placeholder="Mot de passe" required>
                <input type="password" class="form-control mb-3" name="confirm" placeholder="Confirmer le mot de passe" required>

                <button class="btn btn-primary w-100">Créer le compte</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
