<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Vidéo Surveillance - Golden Technology";
include '../includes/header.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-2 rounded">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-dark">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-technology/" class="text-dark">Golden Technology</a></li>
            <li class="breadcrumb-item active" aria-current="page">Vidéo Surveillance</li>
        </ol>
    </nav>
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="<?php echo SITE_URL; ?>/assets/images/services/surveillance.svg" alt="Vidéo Surveillance" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
            <h1 class="mb-4">Vidéo Surveillance</h1>
            <p class="lead">Découvrez nos solutions de vidéo surveillance innovantes pour sécuriser vos locaux, entreprises et espaces publics. Nous proposons des systèmes modernes, connectés et adaptés à tous les besoins.</p>
            <ul>
                <li>Installation de caméras IP et analogiques</li>
                <li>Surveillance à distance via mobile et web</li>
                <li>Maintenance et support technique</li>
                <li>Conseil en sécurité électronique</li>
            </ul>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg mt-3">Demander un devis</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 