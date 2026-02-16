<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }

// ===============================
// Connexion à la base de données
// ===============================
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

// Initialisation des variables
$categories = [
    'nouveau' => 'Nouveau',
    'interview' => 'Interview',
    'tutoriel' => 'Tutoriel',
    'marketing' => 'Marketing'
];
// ===============================
// Traitement du formulaire
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $video_url = $_POST['video_url'];
    $category = $_POST['category'];
    $publish_date = $_POST['publish_date'];
    $created_at = date('Y-m-d H:i:s');

    try {
        if (isset($_FILES['video_url']) && $_FILES['video_url']['error'] == 0) {
            $uploadDir = '../../uploads/webtv/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = uniqid() . '_' . basename($_FILES['video_url']['name']);
            $uploadFile = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['video_url']['tmp_name'], $uploadFile)) {
                $video_url = '/uploads/webtv/' . $fileName; // Chemin à enregistrer en BDD
            } else {
                $error = "Erreur lors de l'upload de la vidéo.";
            }
        } else {
            $error = "Aucune vidéo sélectionnée ou erreur d'upload.";
        }

        $stmt = $pdo->prepare("INSERT INTO webtv_content (title, description, video_url, category, publish_date, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $video_url, $category, $publish_date, $created_at]);
        
        // Redirection après succès
        header('Location: index.php?success=1');
        exit;
    } catch (PDOException $e) {
        $error = 'Erreur lors de l\'ajout : ' . $e->getMessage();
    }
}

$page_title = "Ajouter une émission Web TV";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Ajouter une émission Web TV</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de l'émission</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <!-- <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <option value="Actualités">Actualités</option>
                        <option value="Divertissement">Divertissement</option>
                        <option value="Talk-show">Talk-show</option>
                        <option value="Documentaire">Documentaire</option>
                        <option value="Sport">Sport</option>
                        <option value="Culture">Culture</option>
                        <option value="Musique">Musique</option>
                        <option value="Jeunesse">Jeunesse</option>
                        <option value="Éducation">Éducation</option>
                        <option value="Cuisine">Cuisine</option>
                        <option value="Santé & Bien-être">Santé & Bien-être</option>
                        <option value="Technologie">Technologie</option>
                        <option value="Voyage">Voyage</option>
                        <option value="Cinéma & Séries">Cinéma & Séries</option>
                        <option value="Débat">Débat</option>
                        <option value="Reportage">Reportage</option>
                        <option value="Interview">Interview</option>
                        <option value="Humour">Humour</option>
                        <option value="Science">Science</option>
                        <option value="Vie pratique">Vie pratique</option>
                    </select> -->
                    <label class="form-label">Catégorie</label>
                <select class="form-select" name="category">
                    <option value="">-- Choisir une catégorie --</option>
                    <?php 
                    foreach($categories as $key => $value): ?>
                    <option value="<?= $key ?>" <?= isset($_POST['category']) && $_POST['category'] == $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($value) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                </div>
                <div class="mb-3">
                    <label for="publish_date" class="form-label">Date de diffusion</label>
                    <input type="date" class="form-control" id="publish_date" name="publish_date" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="video_url" class="form-label">URL de la vidéo</label>
                    <input type="text" class="form-control" id="video_url" name="video_url" accept="video/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter l'émission</button>
            </form>
        </div>
    </main>
</div>
<?php include '../../includes/footer.php'; ?> 