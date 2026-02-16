<?php
require_once 'db.php';

function sanitizeInput($data) {
    global $db;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $db->escape($data);
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getServices($limit = null) {
    global $db;
    $sql = "SELECT * FROM tech_services";
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    $result = $db->query($sql);
    
    if (!$result) {
        error_log("Erreur lors de la récupération des services: " . $db->getConnection()->error);
        return [];
    }
    
    $services = [];
    while ($row = $result->fetch_assoc()) {
        // Décoder les entités HTML dans les champs texte
        $row['title'] = html_decode($row['title']);
        $row['description'] = html_decode($row['description']);
        $services[] = $row;
    }
    return $services;
}

function getLatestCourses($limit = 3) {
    global $db;
    $sql = "SELECT * FROM academy_courses ORDER BY created_at DESC LIMIT $limit";
    $result = $db->query($sql);
    
    if (!$result) {
        error_log("Erreur lors de la récupération des cours: " . $db->getConnection()->error);
        return [];
    }
    
    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    return $courses;
}

function getWebTVContent($limit = 3) {
    global $db;
    $sql = "SELECT * FROM webtv_content ORDER BY publish_date DESC LIMIT $limit";
    $result = $db->query($sql);
    
    if (!$result) {
        // Si la table n'existe pas, retourner un tableau vide
        error_log("Erreur lors de la récupération du contenu WebTV: " . $db->getConnection()->error);
        return [];
    }
    
    $content = [];
    while ($row = $result->fetch_assoc()) {
        // Décoder les entités HTML dans les champs texte
        $row['title'] = html_decode($row['title']);
        $row['description'] = html_decode($row['description']);
        $content[] = $row;
    }
    return $content;
}

function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return $slug;
}

function cleanMessage($msg) {
    return str_replace([
        "&#039;", "&amp;#039;", "\\r", "\\n", "\r", "\n"
    ], [
        "'", "'", '', '', '', ''
    ], $msg);
}

function html_decode($text) {
    // Décoder plusieurs fois pour gérer les entités doublement encodées
    $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $decoded = html_entity_decode($decoded, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return $decoded;
}

?>