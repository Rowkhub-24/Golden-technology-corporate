<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    header('Location: ../index.php');
    exit;
}

// Récupérer le service depuis la base
$stmt = $db->prepare("SELECT * FROM tech_services WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    // Service non trouvé
    include '../includes/header.php';
    echo "<div class='container py-5'><h1>Service introuvable</h1></div>";
    include '../includes/footer.php';
    exit;
}

$page_title = $service['title'] . " - Golden Technology";
include '../includes/header.php';
?>

<!-- Service Hero Section -->
<section class="hero-section text-white" style="background-image: linear-gradient(rgba(245, 219, 104, 0.7), rgba(211, 179, 39, 0.7)), url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate><?php echo htmlspecialchars($service['title']); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/golden-technology/" class="text-white">Golden Technology</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($service['title']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Service Details Section -->
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0" data-animate>
            <?php if (!empty($service['image'])): ?>
                <img src="<?php echo SITE_URL . '/' . htmlspecialchars($service['image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" class="img-fluid rounded shadow hover-lift" style="max-height: 500px; object-fit: cover; width: 100%;" onerror="this.onerror=null;this.src='https://via.placeholder.com/600x500?text=<?php echo urlencode($service['title']); ?>';">
            <?php else: ?>
                <img src="https://via.placeholder.com/600x500?text=<?php echo urlencode($service['title']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" class="img-fluid rounded shadow" style="max-height: 500px; width: 100%;">
            <?php endif; ?>
        </div>
        <div class="col-md-6" data-animate>
            <h2 class="section-title mb-4">À propos de ce service</h2>
            <p class="lead"><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg mt-3 hover-lift">Demander un devis</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?> 