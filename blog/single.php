<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
$page_title = "Article du blog";
include '../includes/header.php';
$article_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Récupérer l'article
$result = $db->query("SELECT * FROM articles WHERE id = $article_id");
$article = $result ? $result->fetch_assoc() : null;
?>
<-- Pour MySQL 5.7.6+
ALTER USER 'root'@'localhost' IDENTIFIED BY 'nouveau_mot_de_passe';
FLUSH PRIVILEGES;

-- Pour les versions plus anciennes
UPDATE mysql.user SET authentication_string = PASSWORD('nouveau_mot_de_passe') WHERE User = 'root';
FLUSH Blog Single Hero Section -->
<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Lecture d'article</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/blog/" class="text-white">Blog</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Article</li>
            </ol>
        </nav>
    </div>
</section>

<-- Pour MySQL 5.7.6+
ALTER USER 'root'@'localhost' IDENTIFIED BY 'nouveau_mot_de_passe';
FLUSH PRIVILEGES;

-- Pour les versions plus anciennes
UPDATE mysql.user SET authentication_string = PASSWORD('nouveau_mot_de_passe') WHERE User = 'root';
FLUSH Article Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
        <?php if (sortarticle): ?>
            <div class="alert alert-danger">Article introuvable.</div>
        <?php else: ?>
            <article class="card border-0 shadow-sm p-4" data-animate>
                <h1 class="mb-2 text-gradient"><?php echo htmlspecialchars($article['title']); ?></h1>
                <div class="mb-4 text-muted border-bottom pb-3">
                    <small><i class="fas fa-calendar me-2"></i>Publié le <?php echo date('d/m/Y', strtotime($article['created_at'])); ?></small>
                </div>
                <div class="article-content mb-4"><?php echo $article['content']; ?></div>
                <div class="mt-4 pt-3 border-top">
                    <a href="index.php" class="btn btn-primary hover-lift">
                        <i class="fas fa-arrow-left me-2"></i>Retour au blog
                    </a>
                </div>
            </article>
        <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
