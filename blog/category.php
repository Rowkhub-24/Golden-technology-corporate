<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
$page_title = "Catégorie du blog";
include '../includes/header.php';
$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
// Récupérer la catégorie
$cat_result = $db->query("SELECT * FROM categories WHERE id = $cat_id");
$category = $cat_result ? $cat_result->fetch_assoc() : null;
// Récupérer les articles de la catégorie
$result = $db->query("SELECT * FROM articles WHERE category_id = $cat_id ORDER BY created_at DESC");
$articles = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!-- Blog Category Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Catégorie : <?php echo $category ? htmlspecialchars($category['name']) : 'Inconnue'; ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/blog/" class="text-white">Blog</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Catégorie</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Blog Category Articles Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php if (empty($articles)): ?>
                <div class="col-12"><div class="alert alert-info text-center"><h4>Aucun article dans cette catégorie.</h4></div></div>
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
<?php include '../includes/footer.php'; ?> 