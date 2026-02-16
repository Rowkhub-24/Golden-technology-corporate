<?php
// ===============================
// Configuration de la base de données
// ===============================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'golden_digital_corporate');

// ===============================
// Configuration du site
// ===============================
// Mets ici l’URL de base de ton site, par exemple : http://localhost/Golden%20Technology%20Corporate
define('SITE_NAME', 'Golden Technology Corporate');
define('SITE_URL', 'http://localhost/Golden%20Technology%20Corporate');
define('SITE_EMAIL', 'contact@goldentechnology.com');
define('ADMIN_EMAIL', 'admin@goldentechnology.com');

// ===============================
// Paramètres de sécurité
// ===============================
define('SECRET_KEY', 'votre_cle_secrete_unique');

// ===============================
// Initialisation de la session
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// Gestion des erreurs (à désactiver en production !)
// ===============================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>