<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Intelligence Artificielle - Golden Technology";
include '../includes/header.php';
?>


<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Intelligence Artificielle</h1>
        <p class="lead mb-4" data-animate>Solutions d'IA pour transformer vos processus métiers</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-technology/" class="text-white">Golden Technology</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Intelligence Artificielle</li>
            </ol>
        </nav>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0" data-animate>
                <img src="<?php echo SITE_URL; ?>/assets/images/services/ia.svg" alt="Intelligence Artificielle" class="img-fluid rounded shadow hover-lift">
            </div>
            <div class="col-md-6" data-animate>
                <h2 class="section-title mb-4">Transformez votre Entreprise avec l'IA</h2>
                <p class="lead">Nous développons et intégrons des solutions d'intelligence artificielle pour automatiser, optimiser et transformer vos processus métiers. Profitez de la puissance de l'IA pour booster votre compétitivité.</p>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Développement d'algorithmes sur mesure</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Analyse de données et Machine Learning</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Automatisation intelligente des tâches</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Conseil et accompagnement IA</strong>
                    </li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg hover-lift">
                    <i class="fas fa-lightbulb me-2"></i>Demander un devis
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
