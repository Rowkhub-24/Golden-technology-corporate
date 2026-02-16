<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Formations Techniques - Golden Academy";
include '../includes/header.php';
?>

<section class="hero-section text-white" style="background-image:url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Formations Techniques</h1>
        <p class="lead mb-4" data-animate>Formations pratiques en informatique, réseaux, cybersécurité, développement web, cloud, etc.</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-academy/" class="text-white">Golden Academy</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Formations Techniques</li>
            </ol>
        </nav>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0" data-animate>
                <?php
                $fs_path = realpath(__DIR__ . '/assets/images/formations-techniques.jpg');
                if ($fs_path && file_exists($fs_path)) {
                    echo '<img src="' . SITE_URL . '/assets/images/formations-techniques.jpg" alt="Formations Techniques" class="img-fluid rounded shadow hover-lift" onerror="this.onerror=null;this.src=\'https://via.placeholder.com/600x400?text=Formations+Techniques\';">';
                } else {
                    // placeholder
                }
                ?>
            </div>
            <div class="col-md-6" data-animate>
                <h2 class="section-title mb-4">Apprenez les technologies modernes</h2>
                <p class="lead">Formations pratiques en informatique, réseaux, cybersécurité, développement web, cloud, etc. Apprenez avec des experts du secteur !</p>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Ateliers pratiques et projets réels</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Encadrement par des professionnels</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Accès à des ressources en ligne</strong>
                    </li>
                    <li class="list-group-item border-0 ps-0">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <strong>Certification reconnue</strong>
                    </li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg hover-lift">
                    <i class="fas fa-calendar me-2"></i>Voir les prochaines sessions
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
