<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Supprimer une startup";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Supprimer une startup</h1>
            <div class="alert alert-warning">Êtes-vous sûr de vouloir supprimer cette startup ? Cette action est irréversible.</div>
            <form method="POST">
                <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </main>
</div>
<?php include '../../../includes/footer.php'; ?> 