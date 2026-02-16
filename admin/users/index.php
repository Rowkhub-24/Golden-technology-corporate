<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
if (!isAdmin()) { header('Location: ' . SITE_URL . '/login.php'); exit; }
$page_title = "Gestion des utilisateurs";
$custom_css = ['admin.css'];
// include '../../includes/header.php';
// Récupérer tous les utilisateurs
$result = $db->query("SELECT * FROM users");
$users = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$total_users = count($users);
?>
<div class="admin-container">
    <?php include '../../includes/admin-sidebar.php'; ?>
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Utilisateurs</h1>
            <a href="add.php" class="btn btn-primary mb-3">Ajouter un utilisateur</a>
            <div class="card p-3">
                <div class="mb-3">
                    <div class="d-inline-block px-4 py-2 rounded-pill bg-primary text-white fw-bold shadow-sm" style="font-size:1.1rem;">
                        <i class="fas fa-users me-2"></i>
                        Total utilisateurs : <?php echo $total_users; ?>
                    </div>
                                <div class="card-header py-3 mb-3 border-bottom">
                                    <h6 class="m-0 font-weight-bold text-primary">Liste des Utilisateurs</h6>
                                </div>
                </div>
                <table class="table table-bordered">
                    <thead><tr><th>ID</th><th>Nom d'utilisateur</th><th>Email</th><th>Rôle</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['role']); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn btn-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php
/*$page_features = [
    ['img' => '../../assets/images/admin/users-add.svg', 'title' => 'Ajouter un utilisateur', 'desc' => "Créez des comptes et définissez des rôles (admin, éditeur, abonné)."],
    ['img' => '../../assets/images/admin/users-edit.svg', 'title' => 'Gérer les rôles', 'desc' => "Attribuez des permissions et réinitialisez des mots de passe."],
    ['img' => '../../assets/images/admin/users-report.svg', 'title' => 'Statistiques utilisateurs', 'desc' => "Obtenez un aperçu du nombre d'utilisateurs et de leurs activités."],
];
include '../../includes/page-features.php';*/

?>
<?php include '../../includes/footer.php'; ?> 