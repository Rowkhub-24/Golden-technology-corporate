<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Golden Technology - Solutions Technologiques Innovantes";
$services = getServices();

include '../includes/header.php';
?>

<!-- Technology Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Golden Technology</h1>
        <p class="lead mb-4" data-animate>Des solutions technologiques innovantes pour transformer votre entreprise</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Golden Technology</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Services Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Services Technologiques</h2>
            <p class="section-subtitle">Découvrez nos solutions sur mesure pour répondre à vos besoins</p>
        </div>
        
        <div class="row">
            <?php foreach ($services as $service): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-animate>
                <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                    <?php if (!empty($service['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($service['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($service['title']); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                            <i class="<?php echo !empty($service['icon']) ? $service['icon'] : 'fas fa-cogs'; ?> fa-3x text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <h4 class="card-title text-gradient mb-0"><?php echo htmlspecialchars($service['title']); ?></h4>
                        </div>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($service['description']); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <a href="service.php?slug=<?php echo $service['slug']; ?>" class="btn btn-outline-primary hover-lift">En savoir plus</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title mb-4">Pourquoi choisir Golden Technology ?</h2>
                <div class="accordion" id="whyChooseUsAccordion">
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h3 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Expertise Technique
                            </button>
                        </h3>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#whyChooseUsAccordion">
                            <div class="accordion-body">
                                Notre équipe est composée d'experts certifiés dans divers domaines technologiques, garantissant des solutions de qualité supérieure.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h3 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Approche Personnalisée
                            </button>
                        </h3>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#whyChooseUsAccordion">
                            <div class="accordion-body">
                                Nous prenons le temps de comprendre vos besoins spécifiques pour développer des solutions sur mesure qui répondent parfaitement à vos objectifs.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 shadow-sm">
                        <h3 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Support 24/7
                            </button>
                        </h3>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#whyChooseUsAccordion">
                            <div class="accordion-body">
                                Notre équipe de support est disponible 24 heures sur 24, 7 jours sur 7 pour répondre à vos questions et résoudre tout problème technique.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/assets/images/GOLDEN TECHNOLOGY.png" alt="Pourquoi choisir Golden Technology" class="img-fluid rounded shadow" >
            </div>
        </div>
    </div>
</section>

<!-- Technology Stats Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="counter-box">
                    <h3 class="counter display-4 fw-bold" data-count="150">0</h3>
                    <p class="mb-0">Projets Réalisés</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4 mb-md-0">
                <div class="counter-box">
                    <h3 class="counter display-4 fw-bold" data-count="50">0</h3>
                    <p class="mb-0">Clients Satisfaits</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <h3 class="counter display-4 fw-bold" data-count="30">0</h3>
                    <p class="mb-0">Experts Techniques</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="counter-box">
                    <h3 class="counter display-4 fw-bold" data-count="10">0</h3>
                    <p class="mb-0">Pays Desservis</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology CTA Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <h2 class="mb-3">Prêt à transformer votre entreprise avec nos solutions technologiques ?</h2>
                <p class="mb-0">Contactez-nous dès aujourd'hui pour discuter de vos besoins et découvrir comment nous pouvons vous aider.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg">Contactez-nous</a>
            </div>
        </div>
    </div>
</section>

<?php
/*$page_features = [
    ['img' => '../assets/images/services/network.svg', 'title' => 'Infrastructure Réseau', 'desc' => "Conception et déploiement d'infrastructures résilientes."],
    ['img' => '../assets/images/services/security.svg', 'title' => 'Sécurité & Surveillance', 'desc' => "Solutions de vidéosurveillance et cybersécurité pour entreprises."],
    ['img' => '../assets/images/services/cloud.svg', 'title' => 'Solutions Cloud', 'desc' => "Migration et gestion d'environnements cloud professionnels."],
];
include '../includes/page-features.php';*/

?>
<?php include '../includes/footer.php'; ?>