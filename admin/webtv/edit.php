<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }

// Récupérer l'ID de l'émission
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID d\'émission invalide.');
}
$id = (int)$_GET['id'];

// Charger les données de l'émission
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
    $stmt = $pdo->prepare('SELECT * FROM webtv_content WHERE id = ?');
    $stmt->execute([$id]);
    $emission = $stmt->fetch();
    if (!$emission) {
        die('Émission introuvable.');
    }
} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

$categories = [
    'nouveau' => 'Nouveau',
    'interview' => 'Interview',
    'tutoriel' => 'Tutoriel',
    'marketing' => 'Marketing'
];

$page_title = "Modifier une émission Web TV";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Modifier une émission Web TV</h1>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de l'émission</label>
                    <input type="text" class="form-control" id="title" name="title" required value="<?= htmlspecialchars($emission['title']) ?>">
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach($categories as $key => $value): ?>
                        <option value="<?= $key ?>" <?= $emission['category'] == $key ? 'selected' : '' ?>>
                            <?= htmlspecialchars($value) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="publish_date" class="form-label">Date de diffusion</label>
                    <input type="date" class="form-control" id="publish_date" name="publish_date" required value="<?= htmlspecialchars($emission['publish_date']) ?>">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($emission['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="video_url" class="form-label">URL de la vidéo</label>
                    <?php if (!empty($emission['video_url'])): ?>
                        <div class="mb-2">
                            <small>Vidéo actuelle : <?= htmlspecialchars($emission['video_url']) ?></small>
                        </div>
                    <?php endif; ?>
                    <input type="text" class="form-control" id="video_url" name="video_url">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </main>
</div>
<?php include '../../includes/footer.php'; ?> 