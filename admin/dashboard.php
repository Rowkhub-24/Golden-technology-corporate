<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
// require_once '../includes/auth.php';

// Vérifier que l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ' . SITE_URL . '/login.php');
    exit;
}

$page_title = "Tableau de bord Admin";
$custom_css = ['admin.css'];
// include '../includes/header.php';

// Récupérer les statistiques
$stats = [
    'services' => 0,
    'courses' => 0,
    'webtv' => 0,
    'contacts' => 0
];

$result = $db->query("SELECT COUNT(*) as count FROM tech_services");
$stats['services'] = $result->fetch_assoc()['count'];

$result = $db->query("SELECT COUNT(*) as count FROM academy_courses");
$stats['courses'] = $result->fetch_assoc()['count'];

$result = $db->query("SELECT COUNT(*) as count FROM webtv_content");
$stats['webtv'] = $result->fetch_assoc()['count'];

$result = $db->query("SELECT COUNT(*) as count FROM contacts WHERE status = 'nouveau'");
$stats['contacts'] = $result->fetch_assoc()['count'];
?>

<div class="admin-container">
    <!-- Sidebar -->
    <?php include '../includes/admin-sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="admin-content">
        <div class="container-fluid py-4">
            <h1 class="admin-title">Tableau de bord</h1>
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4" data-animate>
                    <div class="card border-0 shadow-sm card-animated hover-lift h-100 bg-gradient-primary">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                        Services</div>
                                    <div class="h3 mb-0 font-weight-bold text-white"><?php echo $stats['services']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-cogs fa-3x text-white opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4" data-animate>
                    <div class="card border-0 shadow-sm card-animated hover-lift h-100 bg-gradient-success">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                        Formations</div>
                                    <div class="h3 mb-0 font-weight-bold text-white"><?php echo $stats['courses']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-graduation-cap fa-3x text-white opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4" data-animate>
                    <div class="card border-0 shadow-sm card-animated hover-lift h-100 bg-gradient-info">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                        Émissions Web TV</div>
                                    <div class="h3 mb-0 font-weight-bold text-white"><?php echo $stats['webtv']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-tv fa-3x text-white opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-md-6 mb-4" data-animate>
                    <div class="card border-0 shadow-sm card-animated hover-lift h-100 bg-gradient-warning">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                        Nouveaux Contacts</div>
                                    <div class="h3 mb-0 font-weight-bold text-white"><?php echo $stats['contacts']; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-3x text-white opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Contacts -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Derniers messages de contact</h6>
                    <a href="<?php echo SITE_URL; ?>/admin/contacts/" class="btn btn-sm btn-primary">Voir tous</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="recentContactsTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Sujet</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = $db->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
                                while ($contact = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?php echo $contact['name']; ?></td>
                                    <td><?php echo $contact['email']; ?></td>
                                    <td><?php echo $contact['subject']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($contact['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo SITE_URL; ?>/admin/contacts/view.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Recent Courses -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Dernières formations ajoutées</h6>
                            <a href="<?php echo SITE_URL; ?>/admin/academy/courses/" class="btn btn-sm btn-primary">Voir toutes</a>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <?php
                                $result = $db->query("SELECT * FROM academy_courses ORDER BY created_at DESC LIMIT 5");
                                while ($course = $result->fetch_assoc()):
                                ?>
                                <a href="<?php echo SITE_URL; ?>/admin/academy/courses/edit.php?id=<?php echo $course['id']; ?>" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1"><?php echo $course['title']; ?></h5>
                                        <small><?php echo date('d/m/Y', strtotime($course['created_at'])); ?></small>
                                    </div>
                                    <p class="mb-1"><?php echo substr($course['description'], 0, 100); ?>...</p>
                                    <small><?php echo $course['category']; ?></small>
                                </a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Web TV Content -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Dernières émissions Web TV</h6>
                            <a href="<?php echo SITE_URL; ?>/admin/webtv/" class="btn btn-sm btn-primary">Voir toutes</a>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <?php
                                $result = $db->query("SELECT * FROM webtv_content ORDER BY publish_date DESC LIMIT 5");
                                while ($content = $result->fetch_assoc()):
                                ?>
                                <a href="<?php echo SITE_URL; ?>/admin/webtv/edit.php?id=<?php echo $content['id']; ?>" class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1"><?php echo $content['title']; ?></h5>
                                        <small><?php echo date('d/m/Y', strtotime($content['publish_date'])); ?></small>
                                    </div>
                                    <p class="mb-1"><?php echo substr($content['description'], 0, 100); ?>...</p>
                                    <small><?php echo $content['category']; ?></small>
                                </a>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php 
include '../includes/footer.php';
 ?>