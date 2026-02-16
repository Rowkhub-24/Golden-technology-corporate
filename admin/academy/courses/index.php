<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
require_once '../../../includes/db.php'; // Assurez-vous d'inclure le fichier de connexion à la DB

// Vérification des droits admin
if (!isAdmin()) { 
    header('Location: ' . SITE_URL . '/login.php'); 
    exit; 
}

$page_title = "Gestion des formations";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';

try {
    $result = $db->query("SELECT * FROM academy_courses ORDER BY id DESC");
    $courses = $result->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    die("Erreur de base de données: " . $e->getMessage());
}
?>

<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Formations</h1>
            <a href="add.php" class="btn btn-primary mb-3">Ajouter une formation</a>
            
            <?php if (empty($courses)): ?>
                <div class="alert alert-info">Aucune formation disponible</div>
            <?php else: ?>
                <div class="card p-3">
                                    <div class="card-header py-3 mb-3 border-bottom">
                                        <h6 class="m-0 font-weight-bold text-primary">Liste des Formations</h6>
                                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Titre</th>
                                <th>Description</th>
                                <th>Durée</th>
                                <th>Prix</th>
                                <th>Catégorie</th>
                                <th>Instructeur</th>
                                <th>Date début</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?= htmlspecialchars($course['id'] ?? '') ?></td>
                                    <td>
                                        <?php if (!empty($course['image'])): ?>
                                            <img src="<?php echo SITE_URL; ?>/<?= htmlspecialchars($course['image']) ?>" alt="Image" style="max-width: 80px; max-height: 60px;" class="img-thumbnail">
                                        <?php else: ?>
                                            <span class="text-muted">Aucune image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($course['title'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['description'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['duration'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['price'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['category'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['instructor'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($course['start_date'] ?? '') ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="edit.php?id=<?= $course['id'] ?>" class="btn btn-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $course['id'] ?>" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php
/*$page_features = [
    ['img' => '../../../assets/images/admin/courses-add.svg', 'title' => 'Ajouter une formation', 'desc' => "Créer des modules, ajouter des ressources et définir les tarifs."],
    ['img' => '../../../assets/images/admin/courses-edit.svg', 'title' => 'Modifier une formation', 'desc' => "Mettre à jour les contenus, horaires et instructeurs."],
    ['img' => '../../../assets/images/admin/courses-manage.svg', 'title' => 'Suivi des inscriptions', 'desc' => "Consultez les participants et gérez les paiements."],
];
include '../../../includes/page-features.php';*/

?>
<?php include '../../../includes/footer.php'; ?>