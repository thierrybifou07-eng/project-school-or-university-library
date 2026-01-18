<?php
require_once __DIR__ . '/../config/bootstrap.php';

// retire l'utilisateur mais conserve la session pour le message flash
if (isset($_SESSION['user'])) {
	unset($_SESSION['user']);
}

set_flash('Déconnecté — à bientôt', 'success');
header('Location: ' . BASE_URL . '/dashboard.php');
exit;
