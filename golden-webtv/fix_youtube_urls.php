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
    
    echo "<h2>Vérification des URLs YouTube</h2>";
    
    // Récupérer toutes les émissions
    $stmt = $pdo->query("SELECT id, title, video_url FROM webtv_content");
    $emissions = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Titre</th><th>URL actuelle</th><th>Statut</th></tr>";
    
    foreach ($emissions as $emission) {
        $video_url = $emission['video_url'];
        $status = "OK";
        $new_url = $video_url;
        
        // Vérifier si c'est une URL YouTube
        if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
            
            // Si l'URL ne commence pas par https://
            if (!preg_match('/^https:\/\//', $video_url)) {
                $new_url = 'https://' . $video_url;
                $status = "Corrigé : ajout de https://";
            }
            
            // Vérifier le format pour l'embed
            if (preg_match('/youtu(?:\.be|be\.com)\/(?:watch\?v=)?([\w-]{11})/', $new_url, $matches)) {
                $video_id = $matches[1];
                $embed_url = "https://www.youtube.com/embed/" . $video_id;
                $status .= " | ID: $video_id";
            } else {
                $status = "Format YouTube invalide";
            }
        }
        
        echo "<tr>";
        echo "<td>{$emission['id']}</td>";
        echo "<td>" . htmlspecialchars($emission['title']) . "</td>";
        echo "<td>" . htmlspecialchars($video_url) . "</td>";
        echo "<td>" . htmlspecialchars($status) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3>Instructions :</h3>";
    echo "<ul>";
    echo "<li>Pour les URLs YouTube, assurez-vous qu'elles commencent par <code>https://</code></li>";
    echo "<li>Format valide : <code>https://www.youtube.com/watch?v=VIDEO_ID</code></li>";
    echo "<li>Ou : <code>https://youtu.be/VIDEO_ID</code></li>";
    echo "</ul>";
    
    echo "<p><a href='index.php'>← Retour à la page Web TV</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}
?> 