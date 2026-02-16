<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Connexion à la base de données
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// Récupérer toutes les émissions
$stmt = $pdo->query('SELECT * FROM webtv_content ORDER BY publish_date DESC');
$emissions = $stmt->fetchAll();

// Après la requête SQL
echo "<pre>";
print_r($emissions);
echo "</pre>";

$page_title = 'Toutes les émissions Web TV';
$custom_css = ['webtv.css'];
include '../includes/header.php';
?>
<div class="container py-5">
    <h1 class="mb-4 text-center">Toutes les émissions Web TV</h1>
    <div class="row g-4">
        <?php if (empty($emissions)): ?>
            <div class="col-12 text-center">
                <div class="alert alert-info">Aucune émission trouvée.</div>
            </div>
        <?php else: ?>
            <?php foreach ($emissions as $content): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2"><?= htmlspecialchars($content['title']) ?></h5>
                            <div class="mb-1 text-muted">
                                <span class="badge bg-secondary">Catégorie : <?= htmlspecialchars($content['category']) ?></span>
                                <span class="ms-2 small">Diffusé le : <?= htmlspecialchars($content['publish_date']) ?></span>
                            </div>
                            <p class="card-text flex-grow-1">
                                <?= nl2br(htmlspecialchars(mb_strimwidth($content['description'], 0, 120, '...'))) ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0">
                            <a href="watch.php?id=<?= $content['id'] ?>" class="btn btn-info w-100">Voir</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?> 