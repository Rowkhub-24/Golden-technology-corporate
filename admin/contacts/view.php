<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Voir le message de contact";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Détail du message de contact</h1>
            <div class="card p-4 shadow-sm" style="max-width:700px;">
                <!-- À remplir dynamiquement avec les infos du message -->
                <p><strong>Nom :</strong> <!-- nom --></p>
                <p><strong>Email :</strong> <!-- email --></p>
                <p><strong>Sujet :</strong> <!-- sujet --></p>
                <p><strong>Date :</strong> <!-- date --></p>
                <hr>
                <p><strong>Message :</strong></p>
                <p><!-- contenu du message --></p>
                <a href="index.php" class="btn btn-secondary mt-3">Retour à la liste</a>
            </div>
        </div>
    </main>
</div>
<?php include '../../includes/footer.php'; ?> 