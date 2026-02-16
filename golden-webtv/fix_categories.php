<?php
require_once '../includes/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    echo "<h2>Correction des catégories</h2>";
    
    // Mettre à jour les catégories manquantes
    $updates = [
        ['id' => 1, 'category' => 'Divertissement'],
        ['id' => 3, 'category' => 'Humour'],
        ['id' => 4, 'category' => 'Humour'],
        ['id' => 5, 'category' => 'Divertissement']
    ];
    
    $stmt = $pdo->prepare("UPDATE webtv SET category = ? WHERE id = ?");
    
    foreach ($updates as $update) {
        $stmt->execute([$update['category'], $update['id']]);
        echo "<p>✓ Émission ID {$update['id']} : catégorie mise à jour vers '{$update['category']}'</p>";
    }
    
    echo "<h3>Résultat après correction :</h3>";
    
    // Afficher le résultat
    $stmt = $pdo->query("SELECT id, title, category FROM webtv_content ORDER BY id");
    $emissions = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Titre</th><th>Catégorie</th></tr>";
    foreach ($emissions as $emission) {
        echo "<tr>";
        echo "<td>{$emission['id']}</td>";
        echo "<td>" . htmlspecialchars($emission['title']) . "</td>";
        echo "<td>" . htmlspecialchars($emission['category']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><a href='index.php'>← Retour à la page Web TV</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?> 