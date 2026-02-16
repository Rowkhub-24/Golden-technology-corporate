<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$page_title = "Golden Web TV - Média Technologique et Digital";
$latest_content = getWebTVContent(3);
$popular_content = []; // À remplacer par une fonction getPopularWebTVContent()

include '../includes/header.php';
?>

<!-- WebTV Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Golden Web TV</h1>
        <p class="lead mb-4" data-animate>Votre source d'information sur les technologies, l'innovation et le marketing digital</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Golden Web TV</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Latest Content Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header mb-5">
            <h2 class="section-title">Nos Dernières Émissions</h2>
            <p class="section-subtitle">Découvrez notre contenu le plus récent</p>
        </div>
        
        <div class="row">
            <?php if (empty($latest_content)): ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <h4>Aucune émission disponible</h4>
                        <p>Les émissions Web TV seront bientôt disponibles. Revenez plus tard !</p>
                        <a href="<?php echo SITE_URL; ?>/admin/webtv/add.php" class="btn btn-primary">Ajouter une émission (Admin)</a>
                    </div>
                </div>
            <?php else: ?>
            <?php foreach ($latest_content as $content): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-animate>
                <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                    <div class="ratio ratio-16x9">
                        <?php
                        $video_url = $content['video_url'];
                        $thumb = '';
                        // Miniature YouTube
                        if (preg_match('~youtu(?:\.be|be\.com)/(?:watch\?v=)?([\w-]{11})~i', $video_url, $m)) {
                            $youtube_id = $m[1];
                            $thumb = "https://img.youtube.com/vi/$youtube_id/hqdefault.jpg";
                        } elseif (!empty($content['image'])) {
                            $thumb = SITE_URL . '/' . htmlspecialchars($content['image']);
                        } else {
                            $thumb = 'https://via.placeholder.com/480x270?text=Vidéo';
                        }
                        ?>
                        <a href="<?php echo htmlspecialchars($video_url); ?>" target="_blank" rel="noopener" class="d-block position-relative" style="height:100%;">
                            <img src="<?php echo $thumb; ?>" alt="Miniature vidéo" class="card-img-top" style="height:100%;object-fit:cover;">
                            <span style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.6);border-radius:50%;padding:16px;">
                                <i class="fas fa-play fa-2x text-white"></i>
                            </span>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($content['category']); ?></span>
                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($content['publish_date'])); ?></small>
                        </div>
                            <h4 class="card-title"><?php echo htmlspecialchars($content['title']); ?></h4>
                            <p class="card-text"><?php echo htmlspecialchars(substr($content['description'], 0, 100)); ?>...</p>
                    </div>
                    <div class="card-footer bg-transparent">
                            <a href="watch.php?id=<?= $content['id'] ?>" class="btn btn-sm btn-info">Voir</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/golden-webtv/emissions.php" class="btn btn-primary">Voir plus d'émissions</a>
        </div>
    </div>
</section>

<!-- Popular Content Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="section-header mb-5">
            <h2 class="section-title">Émissions Populaires</h2>
            <p class="section-subtitle">Les contenus les plus regardés par notre audience</p>
        </div>
        
        <div class="row">
            <?php foreach ($popular_content as $content): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="ratio ratio-16x9">
                        <iframe src="<?php echo $content['video_url']; ?>" allowfullscreen></iframe>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($content['title']); ?></h5>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted"><?php echo $content['views']; ?> vues</small>
                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($content['publish_date'])); ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categories Section -->
<!-- <section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Catégories</h2>
            <p class="section-subtitle">Découvrez notre contenu par thématique</p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?php echo SITE_URL; ?>/assets/images/category-tech.jpg" class="card-img-top" alt="Technologie">
                    <div class="card-body text-center">
                        <h4 class="card-title">Technologie</h4>
                        <p class="card-text">Les dernières innovations technologiques et leurs impacts sur notre société.</p>
                        <a href="<?php echo SITE_URL; ?>/golden-webtv/category.php?cat=technologie" class="btn btn-outline-primary">Voir les émissions</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?php echo SITE_URL; ?>/assets/images/category-interview.jpg" class="card-img-top" alt="Interviews">
                    <div class="card-body text-center">
                        <h4 class="card-title">Interviews</h4>
                        <p class="card-text">Rencontres avec les acteurs clés de l'écosystème technologique africain.</p>
                        <a href="<?php echo SITE_URL; ?>/golden-webtv/category.php?cat=interview" class="btn btn-outline-primary">Voir les émissions</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?php echo SITE_URL; ?>/assets/images/category-marketing.jpg" class="card-img-top" alt="Marketing Digital">
                    <div class="card-body text-center">
                        <h4 class="card-title">Marketing Digital</h4>
                        <p class="card-text">Stratégies et outils pour réussir votre transformation digitale.</p>
                        <a href="<?php echo SITE_URL; ?>/golden-webtv/marketing-digital.php" class="btn btn-outline-primary">Voir les émissions</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!-- WebTV CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Abonnez-vous à notre chaîne</h2>
        <p class="lead mb-4">Ne manquez aucune de nos émissions en vous abonnant à notre chaîne YouTube.</p>
        <a href="https://youtubecom/@goldentv-wg5it?si=2NzBkaOLINDPRBY0" target="_blank" class="btn btn-light btn-lg">
            <i class="fab fa-youtube me-2"></i> S'abonner
        </a>
    </div>
</section>

<?php
/*$page_features = [
    ['img' => '../assets/images/webtv/studio.svg', 'title' => 'Émissions & Interviews', 'desc' => "Regardez nos émissions et rencontrez des experts du secteur."],
    ['img' => '../assets/images/webtv/behind-scenes.svg', 'title' => 'Coulisses', 'desc' => "Découvrez la préparation et les coulisses de nos productions."],
    ['img' => '../assets/images/webtv/highlights.svg', 'title' => 'Moments forts', 'desc' => "Clips et extraits sélectionnés pour votre écoute rapide."],
];
include '../includes/page-features.php';*/

?>
<?php include '../includes/footer.php'; ?>