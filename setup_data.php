<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Migration des données - Golden Technology Corporate</h2>\n<hr>\n";

// 1. Ajouter colonne image à academy_courses si elle n'existe pas
$sql = "ALTER TABLE academy_courses ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER description";
$result = $db->query($sql);
if ($result || strpos($db->getConnection()->error, 'Duplicate column') !== false) {
    echo "✓ Colonne 'image' ajoutée/existe dans academy_courses<br>\n";
} else {
    echo "✗ Erreur: " . $db->getConnection()->error . "<br>\n";
}

// 2. Ajouter colonne image à webtv_content si elle n'existe pas
$sql = "ALTER TABLE webtv_content ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER description";
$result = $db->query($sql);
if ($result || strpos($db->getConnection()->error, 'Duplicate column') !== false) {
    echo "✓ Colonne 'image' ajoutée/existe dans webtv_content<br>\n";
} else {
    echo "✗ Erreur: " . $db->getConnection()->error . "<br>\n";
}

// 3. Insérer les services manquants
$services = [
    ['Ingénierie Télécoms & Informatique', 'telecom-informatique', 'fas fa-network-wired', 'Télécommunications'],
    ['Marketing Digital', 'marketing-digital', 'fas fa-bullhorn', 'Marketing Digital'],
    ['Sécurité Informatique', 'securite-informatique', 'fas fa-shield-alt', 'Sécurité'],
    ['Consulting IT', 'consulting-it', 'fas fa-comments', 'Consulting'],
];

foreach ($services as $service) {
    $title = $service[0];
    $slug = $service[1];
    $icon = $service[2];
    $category = $service[3];
    $image = 'assets/images/services/' . str_replace('-', '_', $slug) . '.svg';
    
    // Vérifier si le service existe déjà
    $check_sql = "SELECT id FROM tech_services WHERE slug = ?";
    $stmt = $db->getConnection()->prepare($check_sql);
    if ($stmt) {
        $stmt->bind_param('s', $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            // Insérer le service
            $insert_sql = "INSERT INTO tech_services (title, slug, icon, image, description, category, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmt2 = $db->getConnection()->prepare($insert_sql);
            if ($stmt2) {
                $description = "Service " . $title . " pour l'optimisation de votre infrastructure IT.";
                $stmt2->bind_param('ssssss', $title, $slug, $icon, $image, $description, $category);
                $stmt2->execute();
                echo "✓ Service '$title' inséré<br>\n";
                $stmt2->close();
            }
        } else {
            echo "• Service '$title' existe déjà<br>\n";
        }
        $stmt->close();
    }
}

// 4. Remplir les images pour les cours
$sql = "SELECT id FROM academy_courses WHERE image IS NULL OR image = ''";
$result = $db->query($sql);
if ($result) {
    $counter = 0;
    while ($row = $result->fetch_assoc()) {
        $images = ['course-1.svg', 'course-2.svg', 'course-3.svg'];
        $img_index = $counter % count($images);
        $image_path = 'assets/images/courses/' . $images[$img_index];
        
        $sql = "UPDATE academy_courses SET image = ? WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('si', $image_path, $row['id']);
            $stmt->execute();
            echo "✓ Cours " . $row['id'] . " => " . $image_path . "<br>\n";
            $stmt->close();
        }
        $counter++;
    }
}

// 5. Remplir les images pour webtv
$sql = "SELECT id FROM webtv_content WHERE image IS NULL OR image = ''";
$result = $db->query($sql);
if ($result) {
    $counter = 0;
    while ($row = $result->fetch_assoc()) {
        $images = ['thumb-1.svg', 'thumb-2.svg', 'thumb-3.svg'];
        $img_index = $counter % count($images);
        $image_path = 'assets/images/webtv/' . $images[$img_index];
        
        $sql = "UPDATE webtv_content SET image = ? WHERE id = ?";
        $stmt = $db->getConnection()->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('si', $image_path, $row['id']);
            $stmt->execute();
            echo "✓ WebTV " . $row['id'] . " => " . $image_path . "<br>\n";
            $stmt->close();
        }
        $counter++;
    }
}

echo "<hr>\n<p style='color:green; font-weight:bold;'>✓ Migration complétée avec succès!</p>\n";
echo "<p>Vous pouvez maintenant supprimer ce fichier (setup_data.php)</p>\n";
?>
