<?php
require_once '../../../includes/config.php';
require_once '../../../includes/functions.php';
require_once '../../../includes/db.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Modifier une formation";
$custom_css = ['admin.css'];
// include '../../../includes/header.php';

// Récupération de la formation à modifier
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $db->prepare("SELECT * FROM academy_courses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
if (!$course) {
    echo '<div class="alert alert-danger">Formation introuvable.</div>';
    exit;
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $price = $_POST['price'] !== '' ? floatval($_POST['price']) : null;
    $category = $_POST['category'] ?? '';
    $instructor = trim($_POST['instructor'] ?? '');
    $start_date = $_POST['start_date'] ?? null;
    
    // Gestion de l'upload d'image
    $imagePath = $course['image']; // Garder l'ancienne image par défaut
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = '../../../uploads/courses/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $imageName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Supprimer l'ancienne image si elle existe
            if (!empty($course['image']) && file_exists('../../../' . $course['image'])) {
                unlink('../../../' . $course['image']);
            }
            $imagePath = 'uploads/courses/' . $imageName;
        }
    }
    
    $stmt = $db->prepare("UPDATE academy_courses SET title=?, description=?, duration=?, price=?, category=?, instructor=?, start_date=?, image=? WHERE id=?");
    $stmt->bind_param("ssssssssi", $title, $description, $duration, $price, $category, $instructor, $start_date, $imagePath, $id);
    if ($stmt->execute()) {
        header('Location: index.php?success=1');
        exit;
    } else {
        echo '<div class="alert alert-danger">Erreur lors de la modification de la formation.</div>';
    }
}
?>
<div class="admin-container">
    <?php include '../../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Modifier une formation</h1>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre de la formation</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($course['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Durée</label>
                    <input type="text" class="form-control" id="duration" name="duration" value="<?= htmlspecialchars($course['duration']) ?>">
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Prix</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= htmlspecialchars($course['price']) ?>">
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="IA" <?= $course['category']==='IA'?'selected':'' ?>>IA</option>
                        <option value="technologie" <?= $course['category']==='technologie'?'selected':'' ?>>Technologie</option>
                        <option value="professionnel" <?= $course['category']==='professionnel'?'selected':'' ?>>Professionnel</option>
                        <option value="incubateur" <?= $course['category']==='incubateur'?'selected':'' ?>>Incubateur</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="instructor" class="form-label">Instructeur</label>
                    <input type="text" class="form-control" id="instructor" name="instructor" value="<?= htmlspecialchars($course['instructor']) ?>">
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($course['start_date']) ?>">
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image de la formation</label>
                    <?php if (!empty($course['image']) && file_exists('../../../' . $course['image'])): ?>
                        <div class="mb-2">
                            <img src="../../../<?= htmlspecialchars($course['image']) ?>" alt="Image actuelle" style="max-width: 200px; max-height: 150px;" class="img-thumbnail">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <div class="form-text">Formats acceptés: JPG, PNG, GIF. Taille maximale: 5MB. Laissez vide pour garder l'image actuelle.</div>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </main>
</div>
<?php include '../../../includes/footer.php'; ?> 