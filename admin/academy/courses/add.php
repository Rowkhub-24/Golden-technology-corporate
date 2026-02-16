<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
require_once '../../../includes/db.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Ajouter une formation";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';

// === TRAITEMENT DU FORMULAIRE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $price = $_POST['price'] !== '' ? floatval($_POST['price']) : null;
    $category = $_POST['category'] ?? '';
    $instructor = trim($_POST['instructor'] ?? '');
    $start_date = $_POST['start_date'] ?? null;
    
    // Gestion de l'upload d'image
    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../../../uploads/courses/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imagePath = 'uploads/courses/' . $imageName;
        }
    }
    
    $stmt = $db->prepare("INSERT INTO academy_courses (title, description, duration, price, category, instructor, start_date, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $title, $description, $duration, $price, $category, $instructor, $start_date, $imagePath);
    if ($stmt->execute()) {
        // header('Location: index.php?success=1');
        // exit;
    } else {
        echo '<div class="alert alert-danger">Erreur lors de l\'ajout de la formation.</div>';
    }
}
?>
<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Ajouter une formation</h1>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de la formation</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Durée</label>
                    <input type="text" class="form-control" id="duration" name="duration">
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Prix</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price">
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="IA">IA</option>
                        <option value="technologie">Technologie</option>
                        <option value="professionnel">Professionnel</option>
                        <option value="incubateur">Incubateur</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="instructor" class="form-label">Instructeur</label>
                    <input type="text" class="form-control" id="instructor" name="instructor">
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date">
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image de la formation</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille maximale: 5MB</div>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter la formation</button>
            </form>
        </div>
    </main>
</div>
<?php include '../../../includes/footer.php'; ?> 