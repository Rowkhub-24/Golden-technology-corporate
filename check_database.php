<?php
// Script pour vérifier et créer la base de données
require_once 'includes/config.php';

echo "<h2>Vérification de la base de données</h2>";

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

// Vérifier si la table webtv_content existe
$result = $conn->query("SHOW TABLES LIKE 'webtv_content'");
if ($result->num_rows == 0) {
    echo "<p>⚠ Table 'webtv_content' n'existe pas. Création en cours...</p>";
    
    $sql = "CREATE TABLE `webtv_content` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `title` varchar(100) NOT NULL,
        `description` text NOT NULL,
        `video_url` varchar(255) DEFAULT NULL,
        `category` enum('nouveau','interview','tutoriel','marketing') NOT NULL,
        `publish_date` date DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p>✓ Table 'webtv_content' créée avec succès</p>";
        
        // Insérer quelques données d'exemple
        $sample_data = [
            [
                'title' => 'Introduction à l\'Intelligence Artificielle',
                'description' => 'Découvrez les bases de l\'IA et ses applications dans le monde moderne.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'category' => 'nouveau',
                'publish_date' => date('Y-m-d')
            ],
            [
                'title' => 'Interview avec un expert en cybersécurité',
                'description' => 'Entretien exclusif sur les dernières menaces et solutions de sécurité.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'category' => 'interview',
                'publish_date' => date('Y-m-d', strtotime('-1 day'))
            ],
            [
                'title' => 'Tutoriel : Créer une application web moderne',
                'description' => 'Guide étape par étape pour développer une application web responsive.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'category' => 'tutoriel',
                'publish_date' => date('Y-m-d', strtotime('-2 days'))
            ]
        ];
        
        foreach ($sample_data as $data) {
            $sql = "INSERT INTO webtv_content (title, description, video_url, category, publish_date) 
                    VALUES ('" . $conn->real_escape_string($data['title']) . "', 
                            '" . $conn->real_escape_string($data['description']) . "', 
                            '" . $conn->real_escape_string($data['video_url']) . "', 
                            '" . $conn->real_escape_string($data['category']) . "', 
                            '" . $data['publish_date'] . "')";
            
            if ($conn->query($sql) === TRUE) {
                echo "<p>✓ Données d'exemple insérées</p>";
            } else {
                echo "<p>⚠ Erreur lors de l'insertion des données: " . $conn->error . "</p>";
            }
        }
    } else {
        echo "<p>❌ Erreur lors de la création de la table: " . $conn->error . "</p>";
    }
} else {
    echo "<p>✓ Table 'webtv_content' existe déjà</p>";
}

// Vérifier les autres tables importantes
$tables_to_check = ['tech_services', 'academy_courses', 'users', 'contacts'];
foreach ($tables_to_check as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows == 0) {
        echo "<p>⚠ Table '$table' n'existe pas</p>";
    } else {
        echo "<p>✓ Table '$table' existe</p>";
    }
}

$conn->close();

echo "<h3>Vérification terminée</h3>";
echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
?> 