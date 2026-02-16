<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
$page_title = "Blog";
include '../includes/header.php';
// Récupérer les articles
$result = $db->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!-- Blog Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Notre Blog</h1>
        <p class="lead mb-4" data-animate>Découvrez nos derniers articles et actualités technologiques</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Blog Articles Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Articles</h2>
            <p class="section-subtitle">Les dernières nouveautés et tendances technologiques</p>
        </div>
        <div class="row g-4">
            <?php if (empty($articles)): ?>
                <div class="col-12"><div class="alert alert-info text-center"><h4>Aucun article pour le moment.</h4><p>Les articles seront bientôt disponibles. Revenez plus tard !</p></div></div>
            <?php else: ?>
                <?php foreach ($articles as $article): ?>
                    <div class="col-md-6 col-lg-4" data-animate>
                        <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-gradient"><?php echo htmlspecialchars($article['title']); ?></h5>
                                <p class="card-text flex-grow-1"><?php echo substr(strip_tags($article['content']), 0, 120); ?>...</p>
                                <a href="single.php?id=<?php echo $article['id']; ?>" class="btn btn-primary mt-auto hover-lift">Lire la suite</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
$page_features = [
    ['img' => '../assets/images/blog/thumb-tech.svg', 'title' => 'Articles Tech', 'desc' => "Analyses, tutos et actualités sur l'IA et la transformation digitale."],
    ['img' => '../assets/images/blog/thumb-marketing.svg', 'title' => 'Marketing Digital', 'desc' => "Stratégies, cas clients et bonnes pratiques marketing."],
    ['img' => '../assets/images/blog/thumb-career.svg', 'title' => 'Carrières', 'desc' => "Conseils pour progresser dans les métiers IT et télécoms."],
];
include '../includes/page-features.php';
?>

<?php include '../includes/footer.php'; ?> 