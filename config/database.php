<?php
// config/database.php

require_once __DIR__ . '/bootstrap.php';

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=biblio;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Erreur BDD : ' . $e->getMessage());
}
