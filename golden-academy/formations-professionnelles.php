<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Formations Professionnelles - Golden Academy";
include '../includes/header.php';
?>
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Formations Professionnelles</h1>
        <p class="lead mb-4" data-animate>Développez vos compétences en management et développement personnel</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-academy/" class="text-white">Golden Academy</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Formations Professionnelles</li>
            </ol>
        </nav>
    </div>
</section>


<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0" data-animate>
                <img src="<?php echo SITE_URL; ?>/assets/images/formations-professionnelles.jpg" alt="Formations Professionnelles" class="img-fluid rounded shadow hover-lift" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=Formations+Professionnelles';">
            </div>
            <div class="col-md-6" data-animate>
                <h2 class="section-title mb-4">Développez vos Compétences</h2>
                <p class="lead">Formations spécialisées en management, leadership, communication et développement personnel pour accélérer votre carrière professionnelle.</p>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Formateurs expérimentés en entreprise</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Approche pratique et interactive</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Certification professionnelle</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Réseau de professionnels</strong>
                    </li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg hover-lift">
                    <i class="fas fa-graduation-cap me-2"></i>S'inscrire à une formation
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
