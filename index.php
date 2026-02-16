<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Accueil - Innovation Technologique et Formation";
$services = getServices(3);
$courses = getLatestCourses();
$webtv_content = getWebTVContent();

include 'includes/header.php';
?>


<!-- Hero Section -->
<section class="hero-section text-center text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4 text-gradient" data-animate>Golden Technology Corporate</h1>
        <p class="lead mb-5" data-animate>Innovation, Technologie et Formation pour un monde numérique avancé</p>
        <div class="d-flex justify-content-center gap-3 hero-cta" data-animate>
            <a href="#services" class="btn btn-primary btn-lg hover-lift">Nos Services</a>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline-light btn-lg hover-lift">Nous Contacter</a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Golden Technology Services</h2>
            <p class="section-subtitle">Des solutions technologiques innovantes pour votre entreprise</p>
        </div>
        
        <div class="row">
            <?php foreach ($services as $service): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 card-animated hover-lift">
                    <?php if (!empty($service['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                            <i class="<?php echo !empty($service['icon']) ? $service['icon'] : 'fas fa-cogs'; ?> fa-3x text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <h4 class="card-title"><?php echo htmlspecialchars($service['title']); ?></h4>
                        <p class="card-text"><?php echo htmlspecialchars(substr($service['description'], 0, 150)); ?>...</p>
                        <a href="<?php echo SITE_URL; ?>/golden-technology/<?php echo $service['slug']; ?>.php" class="btn btn-outline-primary">En savoir plus</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/golden-technology/" class="btn btn-primary">Voir tous nos services</a>
        </div>
    </div>
</section>

<!-- Academy Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Golden Academy</h2>
            <p class="section-subtitle">Formez-vous aux technologies de demain</p>
        </div>
        
        <div class="row">
            <?php foreach ($courses as $course): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 card-animated hover-lift">
                    <?php if (!empty($course['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                            <i class="fas fa-book fa-3x text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h4 class="card-title"><?php echo $course['title']; ?></h4>
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo $course['instructor']; ?></h6>
                        <p class="card-text"><?php echo substr($course['description'], 0, 100); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary"><?php echo $course['duration']; ?></span>
                            <span class="text-primary fw-bold"><?php echo $course['price'] !== null ? number_format($course['price'], 2) . ' Fcfa' : 'Prix sur demande'; ?></span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="<?php echo SITE_URL; ?>/golden-academy/course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline-primary w-100">Détails</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/golden-academy/" class="btn btn-primary">Voir toutes nos formations</a>
        </div>
    </div>
</section>

<!-- Web TV Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Golden Web TV</h2>
            <p class="section-subtitle">Découvrez nos dernières émissions</p>
        </div>
        
        <div class="row">
            <?php foreach ($webtv_content as $content): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 card-animated hover-lift">
                    <?php if (!empty($content['image'])): ?>
                        <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($content['image']); ?>" alt="<?php echo htmlspecialchars($content['title']); ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php elseif (!empty($content['video_url'])): ?>
                        <?php
                        $video_url = $content['video_url'];
                        if (preg_match('~youtu(?:\.be|be\.com)/(?:watch\?v=)?([\w-]{11})~i', $video_url, $m)) {
                            $youtube_id = $m[1];
                            $thumb = "https://img.youtube.com/vi/$youtube_id/hqdefault.jpg";
                        ?>
                        <a href="<?php echo htmlspecialchars($video_url); ?>" target="_blank" rel="noopener" class="d-block position-relative" style="height:200px;">
                            <img src="<?php echo $thumb; ?>" alt="Miniature YouTube" class="card-img-top" style="height:200px;object-fit:cover;">
                            <span style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.6);border-radius:50%;padding:16px;">
                                <i class="fab fa-youtube fa-2x text-white"></i>
                            </span>
                        </a>
                        <?php } else { ?>
                        <a href="<?php echo htmlspecialchars($video_url); ?>" target="_blank" rel="noopener" class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                            <span class="text-primary">Voir la vidéo</span>
                        </a>
                        <?php } ?>
                    <?php else: ?>
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                            <i class="fas fa-video fa-3x text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($content['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($content['description'], 0, 100)); ?>...</p>
                        <span class="badge bg-secondary"><?php echo htmlspecialchars($content['category']); ?></span>
                    </div>
                    <div class="card-footer bg-transparent">
                        <small class="text-muted">Publié le <?php echo date('d/m/Y', strtotime($content['publish_date'])); ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/golden-webtv/" class="btn btn-primary">Voir plus d'émissions</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <h3 class="mb-0">Abonnez-vous à notre newsletter</h3>
                <p class="mb-0">Recevez les dernières actualités et offres spéciales</p>
            </div>
            <div class="col-md-6">
                <form id="newsletterForm" class="row g-2">
                    <div class="col-8">
                        <input type="email" class="form-control" placeholder="Votre email" required>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-dark w-100">S'abonner</button>
                    </div>
                </form>
                <div id="newsletterResponse" class="mt-2"></div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
/*$page_features = [
    ['img' => 'assets/images/services/consulting.svg', 'title' => 'Nos Services', 'desc' => "Découvrez nos services en télécom, sécurité et marketing digital."],
    ['img' => 'assets/images/courses/course-1.svg', 'title' => 'Formations', 'desc' => "Inscrivez-vous à des formations professionnelles et techniques."],
    ['img' => 'assets/images/webtv/thumb-1.svg', 'title' => 'Golden WebTV', 'desc' => "Regardez des émissions et interviews autour de la tech et du business."],
];
include 'includes/page-features.php';*/
?>