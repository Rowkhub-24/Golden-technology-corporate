<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Ingénierie Télécoms & Informatique - Golden Technology";
include '../includes/header.php';
?>

<!-- Telecom Hero Section -->
<!-- <section class="telecom-hero-section text-white" style="background: linear-gradient(rgba(245, 219, 104, 0.7), rgba(211, 179, 39, 0.7)), url('<?php echo SITE_URL; ?>/assets/images/telecom-bg.jpg'); background-size: cover; background-position: center; padding: 100px 0;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Ingénierie Télécoms & Informatique</h1>
        <p class="lead mb-4">Des solutions de communication et d'infrastructure de pointe pour votre entreprise</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-technology/" class="text-white">Golden Technology</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Télécoms & Informatique</li>
            </ol>
        </nav>
    </div>
</section> -->

<!-- Telecom Content Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title mb-4">Solutions Télécoms & Informatique</h2>
                <p class="lead">Nous concevons, déployons et maintenons des infrastructures de télécommunications et informatiques performantes et sécurisées.</p>
                <p>Dans un monde de plus en plus connecté, disposer d'une infrastructure de télécommunications et informatique fiable est essentiel pour la productivité et la croissance de votre entreprise.</p>
                <p>Nos solutions couvrent l'ensemble des besoins en matière de connectivité, de sécurité et de gestion des données, avec une approche sur mesure adaptée à votre secteur d'activité.</p>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/assets/images/services/telecom.svg" alt="Solutions Télécoms & Informatique" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Telecom Services Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Offres</h2>
            <p class="section-subtitle">Des solutions complètes pour tous vos besoins en télécommunications et informatique</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-network-wired fa-3x mb-3 text-primary"></i>
                        <h4 class="card-title">Réseaux & Infrastructure</h4>
                        <p class="card-text">Conception, déploiement et maintenance de réseaux locaux (LAN), étendus (WAN) et sans fil (Wi-Fi) sécurisés et performants.</p>
                        <ul class="text-start">
                            <li>Réseaux filaires et WiFi</li>
                            <li>Réseaux privés virtuels (VPN)</li>
                            <li>Solutions SD-WAN</li>
                            <li>Réseaux optiques</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-server fa-3x mb-3 text-primary"></i>
                        <h4 class="card-title">Infrastructure Data Center</h4>
                        <p class="card-text">Solutions complètes pour data centers physiques, virtuels et cloud avec haute disponibilité et sécurité renforcée.</p>
                        <ul class="text-start">
                            <li>Virtualisation serveurs</li>
                            <li>Stockage et sauvegarde</li>
                            <li>Cloud hybride</li>
                            <li>Conteneurisation</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-shield-alt fa-3x mb-3 text-primary"></i>
                        <h4 class="card-title">Sécurité Informatique</h4>
                        <p class="card-text">Protection complète de votre infrastructure contre les cybermenaces avec des solutions de sécurité adaptées.</p>
                        <ul class="text-start">
                            <li>Firewalls & IPS</li>
                            <li>Détection d'intrusions</li>
                            <li>Sécurité des emails</li>
                            <li>Audits de sécurité</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Telecom CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Vous avez un projet d'infrastructure télécoms ou informatique ?</h2>
        <p class="lead mb-4">Nos experts sont à votre disposition pour étudier vos besoins et vous proposer la solution la plus adaptée.</p>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-light btn-lg">Demander un devis</a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>