<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "IA Academy - Golden Academy";
include '../includes/header.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-light p-2 rounded">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-dark">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-academy/" class="text-dark">Golden Academy</a></li>
            <li class="breadcrumb-item active" aria-current="page">IA Academy</li>
        </ol>
    </nav>
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="<?php echo SITE_URL; ?>/assets/images/academy/mentors.svg" alt="IA Academy" class="img-fluid rounded shadow" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=IA+Academy';">
        </div>
        <div class="col-md-6">
            <h1 class="mb-4">IA Academy</h1>
            <p class="lead">Formations en intelligence artificielle, machine learning, data science et automatisation. Rejoignez l’élite des experts IA !</p>
            <ul>
                <li>Initiation à l’IA et à la data science</li>
                <li>Projets pratiques et ateliers</li>
                <li>Accompagnement par des professionnels</li>
            </ul>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg mt-3">Demander des infos</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 