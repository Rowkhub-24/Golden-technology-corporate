<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }

// ===============================
// Connexion à la base de données
// ===============================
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
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// Récupération des émissions
$stmt = $pdo->query("SELECT * FROM webtv_content ORDER BY publish_date DESC");
$emissions = $stmt->fetchAll();

$page_title = "Gestion Web TV";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Émissions Web TV</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Émission ajoutée avec succès !</div>
            <?php endif; ?>
            
            <a href="add.php" class="btn btn-primary mb-3">Ajouter une émission</a>
            <div class="card p-3">
                                <div class="card-header py-3 mb-3 border-bottom">
                                    <h6 class="m-0 font-weight-bold text-primary">Liste des Émissions</h6>
                                </div>
                <table class="table table-bordered">
                    <thead><tr><th>ID</th><th>Titre</th><th>Catégorie</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php if (empty($emissions)): ?>
                            <tr><td colspan="5" class="text-center">Aucune émission trouvée</td></tr>
                        <?php else: ?>
                            <?php foreach ($emissions as $emission): ?>
                                <tr>
                                    <td><?= htmlspecialchars($emission['id']) ?></td>
                                    <td><?= htmlspecialchars($emission['title']) ?></td>
                                    <td><?= htmlspecialchars($emission['category']) ?></td>
                                    <td><?= htmlspecialchars($emission['video_url']) ?></td>
                                    <td><?= htmlspecialchars($emission['publish_date']) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="edit.php?id=<?= $emission['id'] ?>" class="btn btn-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $emission['id'] ?>" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php
/*$page_features = [
    ['img' => '../../assets/images/admin/webtv-add.svg', 'title' => 'Ajouter une émission', 'desc' => "Publiez de nouvelles vidéos et gérez leur visibilité."],
    ['img' => '../../assets/images/admin/webtv-edit.svg', 'title' => 'Éditer les émissions', 'desc' => "Modifiez titres, descriptions et dates de publication."],
    ['img' => '../../assets/images/admin/webtv-stats.svg', 'title' => 'Statistiques', 'desc' => "Suivez les vues et l'engagement de vos vidéos."],
];
include '../../includes/page-features.php';*/

?>
<?php include '../../includes/footer.php'; ?> 