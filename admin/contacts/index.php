<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Gestion des contacts";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Messages de contact</h1>
            <div class="card p-3">
                                <div class="card-header py-3 mb-3 border-bottom">
                                    <h6 class="m-0 font-weight-bold text-primary">Messages de Contact</h6>
                                </div>
                <table class="table table-bordered">
                    <thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Sujet</th><th>Date</th><th>Actions</th></tr></thead>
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
    ['img' => '../../assets/images/admin/contacts-inbox.svg', 'title' => 'Voir les messages', 'desc' => "Consultez et répondez aux demandes envoyées via le formulaire de contact."],
    ['img' => '../../assets/images/admin/contacts-archive.svg', 'title' => 'Archiver', 'desc' => "Archivez ou supprimez les messages traités pour garder la boîte propre."],
    ['img' => '../../assets/images/admin/contacts-report.svg', 'title' => 'Exporter', 'desc' => "Exportez les messages pour analyse ou suivi externe."],
];
include '../../includes/page-features.php';*/

?>
<?php include '../../includes/footer.php'; ?> 