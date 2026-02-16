<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
// require_once '../../includes/auth.php';

if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$page_title = "Gestion des Services";
$custom_css = ['admin.css'];
// include '../../includes/header.php';

// Récupérer tous les services
$services = [];
$result = $db->query("SELECT * FROM tech_services ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}
?>

<div class="admin-container">
    <!-- Sidebar -->
    <?php include '../../includes/admin-sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="admin-content">
        <div class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="admin-title">Gestion des Services</h1>
                <a href="add.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Ajouter un service
                </a>
            </div>
            
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success"><?php echo cleanMessage($_SESSION['success_message']); unset($_SESSION['success_message']); ?></div>
            <?php endif; ?>
            
            <div class="card shadow">
                <div class="card-body">
                                    <div class="card-header py-3 mb-4 border-bottom">
                                        <h6 class="m-0 font-weight-bold text-primary">Liste des Services</h6>
                                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="servicesTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <!-- <th>Icône</th> -->
                                    <th>Image</th>
                                    <th>Date de création</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($services as $service): ?>
                                <tr>
                                    <td><?php echo $service['id']; ?></td>
                                    <td><?php echo htmlspecialchars(html_decode($service['title'])); ?></td>
                                    <td><?php echo htmlspecialchars(substr(html_decode($service['description']), 0, 100)); ?>...</td>
                                    <!-- <td><i class="
                                     //<?php echo $service['icon']; ?>
                                      fa-lg"></i></td> -->
                                    <td>
                                        <?php if (!empty($service['image'])): ?>
                                            <img src="<?php echo SITE_URL . '/' . $service['image']; ?>" alt="<?php echo $service['title']; ?>" style="width: 100px; height: auto; border-radius: 5px;">
                                        <?php else: ?>
                                            <span>Aucune image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($service['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="edit.php?id=<?php echo $service['id']; ?>" class="btn btn-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?php echo $service['id']; ?>" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                        <!-- <button class="btn btn-sm btn-danger delete-service" data-id="<?php echo $service['id']; ?>">
                                            <i class="fas fa-trash"></i>
                                        </button> -->
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer ce service ? Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <a href="#" id="confirmDelete" class="btn btn-danger">Supprimer</a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
<?php
/*$page_features = [
    ['img' => '../../assets/images/admin/services-dashboard.svg', 'title' => 'Créer un service', 'desc' => "Ajoutez de nouveaux services visibles sur le site public."],
    ['img' => '../../assets/images/admin/services-edit.svg', 'title' => 'Modifier les services', 'desc' => "Éditez les descriptions, images et paramètres des services existants."],
    ['img' => '../../assets/images/admin/services-manage.svg', 'title' => 'Gérer les actions', 'desc' => "Supprimez ou publiez des services et suivez les dates de création."],
];
include '../../includes/page-features.php';*/
?>
<script>
$(document).ready(function() {
    // Initialise Datatables
    $('#servicesTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json'
        }
    });

    // Utilise la délégation d'événements pour gérer les clics sur les boutons de suppression.
    // Cette méthode garantit que les clics fonctionnent même après que Datatables
    // a redessiné le tableau (pagination, filtrage, etc.).
    $('#servicesTable tbody').on('click', '.delete-service', function() {
        const serviceId = $(this).data('id');
        // Met à jour le lien du bouton de confirmation dans le modal
        $('#confirmDelete').attr('href', `delete.php?id=${serviceId}`);
        
        // Affiche le modal de confirmation
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });
});
</script>
