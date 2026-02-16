<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';

// Vérifier que l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$page_title = "Ajouter un service";
$custom_css = ['admin.css'];

// Récupérer les catégories existantes
$categories_result = $db->query("SELECT DISTINCT category FROM tech_services ORDER BY category");
$existing_categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $existing_categories[] = $row['category'];
}

// include '../../includes/header.php';

// Traitement du formulaire
$success_message = $error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $new_category = sanitizeInput($_POST['new_category'] ?? '');
    $image = $_FILES['image'] ?? null;

    // Gestion de la catégorie
    if ($category === 'nouvelle' && !empty($new_category)) {
        $category = $new_category;
    }

    // Validation
    $errors = [];
    if (empty($title)) $errors[] = "Le titre est requis.";
    if (empty($description)) $errors[] = "La description est requise.";
    if (empty($category)) $errors[] = "La catégorie est requise.";
    if (!$image || $image['error'] === 4) $errors[] = "L'image est requise.";

    // Upload image
    $image_path ="";
    if (!$errors && $image && $image['error'] === 0) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = "Format d'image non autorisé.";
        } else {
            $new_name = 'service_' . time() . '.' . $ext;
            $upload_dir = realpath(__DIR__ . '/../../assets/images');
            if ($upload_dir === false) {
                $errors[] = "Le dossier d'upload n'existe pas.";
            } else {
                $dest = $upload_dir . DIRECTORY_SEPARATOR . $new_name;
                $db_path = '../../assets/images' . $new_name; // Chemin à stocker en base
                if (move_uploaded_file($image['tmp_name'], $dest)) {
                    $image_path = $db_path;
                } else {
                    $errors[] = "Erreur lors de l'upload de l'image.";
                }
            }
        }
    }

    // Insertion en base
    if (!$errors) {
        $slug = generateSlug($title);
        $sql = "INSERT INTO tech_services (title, slug, description, category, image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssss", $title, $slug, $description, $category, $image_path);
        if ($stmt->execute()) {
            $success_message = "Service ajouté avec succès !";
        } else {
            $error_message = "Erreur lors de l'ajout du service.";
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}
?>

<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Ajouter un service</h1>
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo str_replace([
                    "&#039;", "&amp;#039;", "\\r", "\\n", "\r", "\n"
                ], [
                    "'", "'", '', '', '', ''
                ], $success_message); ?></div>
            <?php elseif ($error_message): ?>
                <div class="alert alert-danger"><?php echo str_replace([
                    "&#039;", "&amp;#039;", "\\r", "\\n", "\r", "\n"
                ], [
                    "'", "'", '', '', '', ''
                ], $error_message); ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm" style="max-width:600px;">
                <div class="mb-3">
                    <label for="title" class="form-label">Titre du service</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($existing_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="nouvelle">+ Ajouter une nouvelle catégorie</option>
                    </select>
                    <div id="newCategoryDiv" style="display: none; margin-top: 10px;">
                        <input type="text" class="form-control" id="new_category" name="new_category" placeholder="Nouvelle catégorie">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter le service</button>
            </form>
            
            <script>
            document.getElementById('category').addEventListener('change', function() {
                var newCategoryDiv = document.getElementById('newCategoryDiv');
                var newCategoryInput = document.getElementById('new_category');
                
                if (this.value === 'nouvelle') {
                    newCategoryDiv.style.display = 'block';
                    newCategoryInput.required = true;
                    newCategoryInput.focus();
                } else {
                    newCategoryDiv.style.display = 'none';
                    newCategoryInput.required = false;
                    newCategoryInput.value = '';
                }
            });
            
            // Vérifier au chargement si "nouvelle" est sélectionnée
            document.addEventListener('DOMContentLoaded', function() {
                var categorySelect = document.getElementById('category');
                if (categorySelect.value === 'nouvelle') {
                    document.getElementById('newCategoryDiv').style.display = 'block';
                    document.getElementById('new_category').required = true;
                }
            });
            </script>
        </div>
    </main>
</div>

<?php include '../../includes/footer.php'; ?>