<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Gestion des startups";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Startups incubées</h1>
            <a href="add.php" class="btn btn-primary mb-3">Ajouter une startup</a>
            <div class="card p-3">
                                <div class="card-header py-3 mb-3 border-bottom">
                                    <h6 class="m-0 font-weight-bold text-primary">Liste des Startups</h6>
                                </div>
                <table class="table table-bordered">
                    <thead><tr><th>ID</th><th>Nom</th><th>Fondateur</th><th>Catégorie</th><th>Actions</th></tr></thead>
                    <tbody>
                        <!-- À remplir dynamiquement -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php
/*$page_features = [
    ['img' => '../../../assets/images/admin/startups-apply.svg', 'title' => 'Ajouter une startup', 'desc' => "Soumettez de nouvelles candidatures pour l'incubation."],
    ['img' => '../../../assets/images/admin/startups-mentor.svg', 'title' => 'Assignation des mentors', 'desc' => "Associez des mentors et suivez le progrès des projets."],
    ['img' => '../../../assets/images/admin/startups-report.svg', 'title' => 'Suivi & rapports', 'desc' => "Générez des rapports et évaluations des startups incubées."],
];
include '../../../includes/page-features.php';*/

?>
<?php include '../../../includes/footer.php'; ?> 