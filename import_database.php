<?php
// Script pour importer complètement la base de données
require_once 'includes/config.php';

echo "<h2>Import de la base de données</h2>";

// Connexion à MySQL sans spécifier de base de données
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

echo "<p>✓ Connexion MySQL réussie</p>";

// Vérifier si la base de données existe
$result = $conn->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
if ($result->num_rows == 0) {
    echo "<p>⚠ Base de données '" . DB_NAME . "' n'existe pas. Création en cours...</p>";
    
    $sql = "CREATE DATABASE " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Base de données '" . DB_NAME . "' créée avec succès</p>";
    } else {
        echo "<p>❌ Erreur lors de la création de la base de données: " . $conn->error . "</p>";
        exit;
    }
} else {
    echo "<p>✓ Base de données '" . DB_NAME . "' existe déjà</p>";
}

// Se connecter à la base de données spécifique
$conn->select_db(DB_NAME);

// Lire le fichier SQL
$sql_file = 'golden_digital_corporate.sql';
if (!file_exists($sql_file)) {
    echo "<p>❌ Fichier SQL non trouvé: $sql_file</p>";
    exit;
}

echo "<p>📖 Lecture du fichier SQL...</p>";

$sql_content = file_get_contents($sql_file);

// Diviser le contenu en requêtes individuelles
$queries = explode(';', $sql_content);

$success_count = 0;
$error_count = 0;

foreach ($queries as $query) {
    $query = trim($query);
    
    // Ignorer les lignes vides et les commentaires
    if (empty($query) || strpos($query, '--') === 0 || strpos($query, '/*') === 0) {
        continue;
    }
    
    // Exécuter la requête
    if ($conn->query($query) === TRUE) {
        $success_count++;
        echo "<p>✓ Requête exécutée avec succès</p>";
    } else {
        $error_count++;
        echo "<p>⚠ Erreur dans la requête: " . $conn->error . "</p>";
        echo "<p>Requête: " . substr($query, 0, 100) . "...</p>";
    }
}

$conn->close();

echo "<h3>Import terminé</h3>";
echo "<p>✅ Requêtes réussies: $success_count</p>";
echo "<p>⚠ Requêtes en erreur: $error_count</p>";

if ($error_count == 0) {
    echo "<p>🎉 Import complet réussi !</p>";
} else {
    echo "<p>⚠ Certaines requêtes ont échoué. Vérifiez les erreurs ci-dessus.</p>";
}

echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
?> 