<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Golden Academy - Formation et Incubation Technologique";
$courses = getLatestCourses(6);
$startups = []; // À remplacer par une fonction getStartups()

include '../includes/header.php';
?>

<!-- Academy Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Golden Academy</h1>
        <p class="lead mb-4" data-animate>Formez-vous aux technologies de demain et transformez vos idées en réalité</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Golden Academy</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Academy About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title mb-4">Notre Mission</h2>
                <p class="lead">Former la prochaine génération de professionnels technologiques et accompagner les entrepreneurs dans le développement de leurs projets innovants.</p>
                <p>Golden Academy combine expertise pédagogique et savoir-faire technologique pour offrir des formations de qualité dans les domaines les plus porteurs du numérique.</p>
                <p>Notre incubateur technologique accompagne les startups à fort potentiel en leur fournissant les ressources, l'expertise et le réseau dont elles ont besoin pour réussir.</p>
                <div class="mt-4">
                    <a href="<?php echo SITE_URL; ?>/golden-academy/formations-techniques.php" class="btn btn-primary me-2">Nos Formations</a>
                    <a href="<?php echo SITE_URL; ?>/golden-academy/incubateur.php" class="btn btn-outline-primary">Notre Incubateur</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?php echo SITE_URL; ?>/assets/images/academy/classroom.svg" alt="Golden Academy" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Courses Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Formations</h2>
            <p class="section-subtitle">Découvrez nos programmes de formation dans les technologies émergentes</p>
        </div>
        
        <div class="row">
            <?php foreach ($courses as $course): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-animate>
                <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                    <?php if (!empty($course['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                            <i class="fas fa-book fa-3x text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-<?php echo $course['category'] === 'IA' ? 'danger' : ($course['category'] === 'technologie' ? 'primary' : 'success'); ?>"><?php echo $course['category']; ?></span>
                            <small class="text-muted"><?php echo $course['duration']; ?></small>
                        </div>
                        <h4 class="card-title text-gradient"><?php echo $course['title']; ?></h4>
                        <p class="card-text flex-grow-1"><?php echo substr($course['description'], 0, 150); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="text-primary fw-bold"><?php echo $course['price'] !== null ? number_format($course['price'], 2) . ' Fcfa' : 'Prix sur demande'; ?></span>
                            <a href="<?php echo SITE_URL; ?>/golden-academy/course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary hover-lift">Détails</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/golden-academy/formations-techniques.php" class="btn btn-primary">Voir toutes nos formations</a>
        </div>
    </div>
</section>

<!-- Incubator Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Notre Incubateur Technologique</h2>
            <p class="section-subtitle">Accélérez votre startup avec notre programme d'accompagnement</p>
        </div>
        
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">Pourquoi rejoindre notre incubateur ?</h3>
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-primary me-2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5>Accès à nos experts</h5>
                                        <p>Bénéficiez de l'expertise de nos mentors et de notre réseau de professionnels.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-3">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-primary me-2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5>Espace de travail</h5>
                                        <p>Accès à nos locaux équipés et à nos infrastructures technologiques.</p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-primary me-2"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5>Opportunités de financement</h5>
                                        <p>Présentation à nos partenaires investisseurs et accès à des programmes de financement.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="mt-4">
                            <a href="<?php echo SITE_URL; ?>/golden-academy/incubateur.php" class="btn btn-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4">Nos Startups Incubées</h3>
                        <div class="row">
                            <?php foreach ($startups as $startup): ?>
                            <div class="col-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/startups/<?php echo $startup['logo_path']; ?>" alt="<?php echo $startup['name']; ?>" class="img-fluid me-2" style="max-width: 50px;">
                                    <h5><?php echo $startup['name']; ?></h5>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4">
                            <a href="<?php echo SITE_URL; ?>/golden-academy/startups.php" class="btn btn-outline-primary">Voir toutes nos startups</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Témoignages</h2>
            <p class="section-subtitle">Ce que nos étudiants et startups disent de nous</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"La formation en intelligence artificielle de Golden Academy a complètement transformé ma carrière. Les formateurs sont des experts et le contenu est très pratique."</p>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo SITE_URL; ?>/assets/images/testimonial1.jpg" alt="Jean Koffi" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Jean Koffi</h5>
                                <p class="text-muted mb-0">Développeur IA, Orange CI</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"L'incubateur nous a fourni les ressources et le mentorat dont nous avions besoin pour développer notre solution de paiement mobile. Aujourd'hui, nous avons plus de 50 000 utilisateurs."</p>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo SITE_URL; ?>/assets/images/testimonial2.jpg" alt="Amina Diarra" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Amina Diarra</h5>
                                <p class="text-muted mb-0">CEO, PayAfrik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                        </div>
                        <p class="card-text mb-4">"Les formations professionnelles de Golden Academy sont parfaitement adaptées au marché du travail. J'ai pu décrocher un emploi avant même la fin de ma formation."</p>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo SITE_URL; ?>/assets/images/testimonial3.jpg" alt="Paul Akpa" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Paul Akpa</h5>
                                <p class="text-muted mb-0">Administrateur Systèmes, MTN</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
/*$page_features = [
    ['img' => '../assets/images/academy/classroom.svg', 'title' => 'Formations Professionnelles', 'desc' => "Programmes certifiants pour développer des compétences pratiques."],
    ['img' => '../assets/images/academy/incubator.svg', 'title' => 'Incubateur', 'desc' => "Accompagnement, mentorat et accès au financement pour startups."],
    ['img' => '../assets/images/academy/mentors.svg', 'title' => 'Mentors & Experts', 'desc' => "Rencontrez des experts et bénéficiez d'un coaching sur-mesure."],
];
include '../includes/page-features.php';*/

?>
<?php include '../includes/footer.php'; ?>