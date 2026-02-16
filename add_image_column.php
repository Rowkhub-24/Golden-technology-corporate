<?php
require 'includes/config.php';
require 'includes/functions.php';

try {
    $result = $db->query('ALTER TABLE academy_courses ADD COLUMN image VARCHAR(255) DEFAULT NULL');
    if ($result) {
        echo 'Colonne image ajoutée avec succès à la table academy_courses';
    } else {
        echo 'Erreur lors de l\'ajout de la colonne: ' . $db->error;
    }
} catch (Exception $e) {
    echo 'Erreur: ' . $e->getMessage();
}
?>