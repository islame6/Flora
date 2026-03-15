<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flora_boutique');

// Connexion à MySQLi
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Vérification de la connexion
if ($mysqli->connect_error) {
    die("Échec de la connexion : " . $mysqli->connect_error);
}

// Création de la base de données si elle n'existe pas
$mysqli->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db(DB_NAME);

// Activation des rapports d'erreurs MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Chemins de base
define('BASE_URL', '/nectar-inspired/public/');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');

// Démarrage de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
