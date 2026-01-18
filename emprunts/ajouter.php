<?php
require_once '../config/database.php';
require_once __DIR__ . '/../partials/header.php';
if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

// Étudiants
$etudiants = $pdo->query("SELECT CodeEtudiant, Nom, Prenom FROM etudiant")->fetchAll();

// Livres disponibles UNIQUEMENT
$livres = $pdo->query("
    SELECT *
    FROM livre
    WHERE CodeLivre NOT IN (
        SELECT CodeLivre
        FROM emprunter
        WHERE DateRetour IS NULL
    )
")->fetchAll();


$erreur = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $etudiant = $_POST['etudiant'] ?? '';
    $livre = $_POST['livre'] ?? '';
    $date = date('Y-m-d');

    if ($etudiant && $livre) {

        // Vérifier si le livre est déjà emprunté
        $check = $pdo->prepare("
    SELECT COUNT(*) 
    FROM emprunter
    WHERE CodeLivre = :l
      AND DateRetour IS NULL
");
        $check->execute([':l' => $livre]);

        if ($check->fetchColumn() > 0) {
            $erreur = "Ce livre est déjà emprunté.";
        } else {
            // INSERT ici
        }

        $check2 = $pdo->prepare("
    SELECT COUNT(*) 
    FROM emprunter
    WHERE CodeLivre = :l
      AND CodeEtudiant = :e
      AND DateRetour IS NULL
");
        $check2->execute([
            ':l' => $livre,
            ':e' => $etudiant
        ]);

        if ($check2->fetchColumn() > 0) {
            $erreur = "Cet étudiant a déjà ce livre.";
        }


        $sql = "
        INSERT INTO emprunter (CodeEtudiant, CodeLivre, DateEmprunt, DateRetour)
        VALUES (:e, :l, :d, NULL)
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':e' => $etudiant,
            ':l' => $livre,
            ':d' => $date
        ]);

        set_flash('Emprunt enregistré avec succès', 'success');
        header('Location: index.php');
        exit;
    } else {
        $erreur = "Sélection invalide";
    }
}



?>


<h1>Nouvel emprunt</h1>

<?php if ($erreur): ?>
    <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title mb-3">📕 Nouvel emprunt</h5>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Étudiant</label>
                <select class="form-select" name="etudiant" required>

                    <option value="">-- Choisir --</option>
                    <?php foreach ($etudiants as $e): ?>
                        <option value="<?= $e['CodeEtudiant'] ?>">
                            <?= htmlspecialchars($e['Nom'] . ' ' . $e['Prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br><br>

                <label>Livre disponible :</label><br>
                <select name="livre" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($livres as $l): ?>
                        <option value="<?= $l['CodeLivre'] ?>">
                            <?= htmlspecialchars($l['Titre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <br><br>

                <button type="submit" class="btn btn-success">Emprunter</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
  <?php require_once __DIR__ . '/../partials/footer.php'; ?>