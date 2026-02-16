<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }

// Récupérer l'ID du service à supprimer
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    // Rediriger si l'ID est invalide
    header('Location: index.php');
    exit;
}

// 1. Récupérer le chemin de l'image avant de supprimer l'enregistrement
$stmt = $db->prepare("SELECT image FROM tech_services WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();
$image_path = ($service && !empty($service['image'])) ? $service['image'] : null;

// 2. Supprimer l'enregistrement de la base de données
$stmt = $db->prepare("DELETE FROM tech_services WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // 3. Si la suppression en BDD a réussi, supprimer le fichier image physique
    if ($image_path && file_exists(realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $image_path)) {
        unlink(realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $image_path);
    }
    $_SESSION['success_message'] = "Service supprimé avec succès.";
} else {
    $_SESSION['error_message'] = "Erreur lors de la suppression du service.";
}

// 4. Rediriger vers la liste des services
header('Location: index.php');
exit; 