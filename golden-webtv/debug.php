<?php
require_once '../includes/config.php';

// Test avec PDO
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8$p',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "<h2>Test avec PDO</h2>";
    
    // Vérifier si la table existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'webtv'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Table webtv_content existe</p>";
        
        // Compter les émissions
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM webtv_content");
        $count = $stmt->fetch()['count'];
        echo "<p>Nombre d'émissions : $count</p>";
        
        if ($count > 0) {
            // Afficher les émissions
            $stmt = $pdo->query("SELECT * FROM webtv_content ORDER BY publish_date DESC LIMIT 5");
            $emissions = $stmt->fetchAll();
            
            echo "<h3>Dernières émissions :</h3>";
            echo "<pre>";
            print_r($emissions);
            echo "</pre>";
        } else {
            echo "<p style='color: red;'>✗ Aucune émission trouvée</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Table webtv n'existe pas</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur PDO : " . $e->getMessage() . "</p>";
}

// Test avec mysqli (comme dans functions.php)
echo "<h2>Test avec mysqli</h2>";
require_once '../includes/db.php';

try {
    $sql = "SELECT COUNT(*) as count FROM webtv_content";
    $result = $db->query($sql);
    
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>Nombre d'émissions (mysqli) : " . $row['count'] . "</p>";
        
        if ($row['count'] > 0) {
            $sql = "SELECT * FROM webtv_content ORDER BY publish_date DESC LIMIT 3";
            $result = $db->query($sql);
            $content = [];
            while ($row = $result->fetch_assoc()) {
                $content[] = $row;
            }
            
            echo "<h3>Résultat de getWebTVContent() :</h3>";
            echo "<pre>";
            print_r($content);
            echo "</pre>";
        }
    } else {
        echo "<p style='color: red;'>Erreur mysqli : " . $db->getConnection()->error . "</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur mysqli : " . $e->getMessage() . "</p>";
}

echo "<h2>Configuration</h2>";
echo "<p>DB_HOST : " . DB_HOST . "</p>";
echo "<p>DB_NAME : " . DB_NAME . "</p>";
echo "<p>DB_USER : " . DB_USER . "</p>";
?> 