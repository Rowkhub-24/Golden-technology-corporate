<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Modifier une startup";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Modifier une startup</h1>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="name" class="form-label">Nom de la startup</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="founder" class="form-label">Fondateur</label>
                    <input type="text" class="form-control" id="founder" name="founder" required>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <input type="text" class="form-control" id="category" name="category" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </main>
</div>
<?php include '../../../includes/footer.php'; ?> 