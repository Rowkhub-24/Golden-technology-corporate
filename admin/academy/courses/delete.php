<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
require_once '../../../includes/db.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = $db->prepare("DELETE FROM academy_courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header('Location: index.php?success=1');
        exit;
    } else {
        echo '<div class="alert alert-danger">Erreur lors de la suppression.</div>';
    }
} else {
    echo '<div class="alert alert-danger">ID manquant ou invalide.</div>';
}
?> 