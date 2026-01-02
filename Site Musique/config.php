<?php
// =============================================
// FICHIER DE CONFIGURATION - CONNEXION BDD
// =============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'site_web');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Démarrage de la session
session_start();

// Variables globales
define('SITE_URL', 'http://localhost/Site%20Musique/');
define('SITE_NAME', 'Mon Site Web');

// Fonctions utiles
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function clean($data) {
    return htmlspecialchars(trim($data));
}

function debug($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}
?>
