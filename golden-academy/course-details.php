<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/db.php';

$page_title = "Details du cours - Golden Academy";
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$course = null;

if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM academy_courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();
}

if (empty($course)) {
    header('Location: ' . SITE_URL . '/golden-academy/');
    exit;
}

include '../includes/header.php';
?>

<section class="hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate><?php echo htmlspecialchars($course['title']); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-academy/" class="text-white">Golden Academy</a></li>
                <li class="breadcrumb-item active text-white">Details</li>
            </ol>
        </nav>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-4" data-animate>
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">Informations</h5>
                </div>
                <div class="card-body">
                    <p><strong>Categorie:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($course['category']); ?></span></p>
                    <p><strong>Duree:</strong> <?php echo htmlspecialchars($course['duration']); ?></p>
                    <p><strong>Instructeur:</strong> <?php echo htmlspecialchars($course['instructor']); ?></p>
                    <p><strong>Prix:</strong> <span class="text-primary fw-bold"><?php echo number_format($course['price'], 2); ?> Fcfa</span></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm" data-animate>
                <div class="card-header bg-gradient-success text-white">
                    <h5 class="mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p class="lead"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3" data-animate>
                <?php if (!empty($course['image'])): ?>
                    <img src="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($course['image']); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($course['title']); ?>" style="height: 300px; object-fit: cover;" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x400?text=<?php echo urlencode($course['title']); ?>';">
                <?php else: ?>
                    <img src="https://via.placeholder.com/600x400?text=<?php echo urlencode($course['title']); ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($course['title']); ?>" style="height: 300px;">
                <?php endif; ?>
            </div>

            <div class="card border-0 shadow-sm p-3 mb-3" data-animate>
                <h5 class="text-gradient mb-3">Contact</h5>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary w-100 mb-2">Nous contacter</a>
                <a href="mailto:contact@golden-technology.com" class="btn btn-outline-primary w-100">Email</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
