<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
// Récupérer l'ID du service à modifier
$service = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("SELECT * FROM tech_services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();
    if (!$service) {
        // Service non trouvé
        header('Location: index.php');
        exit;
    }
} else {
    // Pas d'ID fourni
    header('Location: index.php');
    exit;
}
$page_title = "Modifier un service";
$custom_css = ['admin.css'];

// Récupérer les catégories existantes
$categories_result = $db->query("SELECT DISTINCT category FROM tech_services ORDER BY category");
$existing_categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $existing_categories[] = $row['category'];
}

// include '../../includes/header.php';

// Traitement du formulaire de modification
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

    $errors = [];
    if (empty($title)) $errors[] = "Le titre est requis.";
    if (empty($description)) $errors[] = "La description est requise.";
    if (empty($category)) $errors[] = "La catégorie est requise.";

    // Gestion de l'image
    $image_path = $service['image']; // Par défaut, garder l'image existante
    if ($image && $image['error'] === 0) {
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
                // Vérifier que le dossier est inscriptible par le serveur web
                if (!is_writable($upload_dir)) {
                    $suggest = "sudo chown -R daemon:daemon " . escapeshellarg($upload_dir) . " && sudo chmod -R 775 " . escapeshellarg($upload_dir);
                    $errors[] = "Le dossier d'upload ('" . $upload_dir . "') n'est pas accessible en écriture par le serveur web. Pour corriger, exécutez par exemple : " . $suggest;
                } else {
                    $dest = $upload_dir . DIRECTORY_SEPARATOR . $new_name;
                    $db_path = 'assets/images/' . $new_name;
                    // Vérifier que le fichier provient bien d'un upload HTTP
                    if (is_uploaded_file($image['tmp_name']) && move_uploaded_file($image['tmp_name'], $dest)) {
                        $image_path = $db_path;
                    } else {
                        $err = error_get_last();
                        $detail = $err && isset($err['message']) ? ' Détail: ' . $err['message'] : '';
                        $errors[] = "Erreur lors de l'upload de l'image." . $detail;
                    }
                }
            }
        }
    }

    // Mise à jour en base
    if (!$errors) {
        $sql = "UPDATE tech_services SET title=?, description=?, category=?, image=? WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssssi", $title, $description, $category, $image_path, $service['id']);
        if ($stmt->execute()) {
            $success_message = "Service modifié avec succès !";
            // Rafraîchir les données du service
            $service['title'] = $title;
            $service['description'] = $description;
            $service['category'] = $category;
            $service['image'] = $image_path;
        } else {
            $error_message = "Erreur lors de la modification du service.";
        }
    } else {
        $error_message = implode('<br>', $errors);
        // Nettoyer les caractères spéciaux et entités HTML
        $error_message = str_replace(['\r', '\n', "&#039;"], ['', '', "'"], $error_message);
    }
}
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Modifier un service</h1>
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
                    <input type="text" class="form-control" id="title" name="title" required value="<?php echo htmlspecialchars(html_decode($service['title'] ?? '')); ?>">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars(html_decode($service['description'] ?? '')); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="category" class="form-label">Catégorie</label>
                    <select class="form-control" id="category" name="category" required>
                        <option value="">-- Choisir une catégorie --</option>
                        <?php foreach ($existing_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo ($service['category'] === $cat) ? 'selected' : ''; ?>>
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
                    <?php if (!empty($service['image'])): ?>
                        <div class="mb-2">
                            <img src="<?php echo SITE_URL . '/' . $service['image']; ?>" alt="Image actuelle" style="max-width:120px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small class="form-text text-muted">Laisser vide pour conserver l'image actuelle.</small>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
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