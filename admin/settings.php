<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Paramètres du site";
$custom_css = ['admin.css'];
// include '../includes/header.php';
?>
<div class="admin-container">
    <?php include '../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Paramètres du site</h1>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:700px;">
                <div class="mb-3">
                    <label for="site_name" class="form-label">Nom du site</label>
                    <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo SITE_NAME; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="site_email" class="form-label">Email de contact</label>
                    <input type="email" class="form-control" id="site_email" name="site_email" value="<?php echo SITE_EMAIL; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="site_logo" class="form-label">Logo du site</label>
                    <input type="file" class="form-control" id="site_logo" name="site_logo" accept="image/*">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </main>
</div>
<?php include '../includes/footer.php'; ?> 