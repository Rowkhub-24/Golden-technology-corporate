<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/images/logo.png" type="image/png">
</head>
<!-- Sidebar -->
<nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <img src="<?php echo SITE_URL; ?>/assets/images/GOLDEN TECHNOLOGY.png" alt="Golden Technology Corporate" height="40">
        </a>
        <h3>Golden Technology Admin </h3>
        <strong>GT</strong>
    </div>

    <ul class="list-unstyled components">
        <li class="active">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php">
                <i class="fas fa-tachometer-alt"></i>
                <span>Tableau de bord</span>
            </a>
        </li>
        
        <!-- Golden Technology -->
        <li>
            <a href="#techSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-cogs"></i>
                <span>Golden Technology</span>
            </a>
            <ul class="collapse list-unstyled" id="techSubmenu">
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/services/">
                        <i class="fas fa-list"></i>
                        <span>Tous les services</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/services/add.php">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter un service</span>
                    </a>
                </li>
            </ul>
        </li>
        
        <!-- Golden Academy -->
        <li>
            <a href="#academySubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-graduation-cap"></i>
                <span>Golden Academy</span>
            </a>
            <ul class="collapse list-unstyled" id="academySubmenu">
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/academy/courses/">
                        <i class="fas fa-book"></i>
                        <span>Formations</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/academy/courses/add.php">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter une formation</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/academy/startups/">
                        <i class="fas fa-rocket"></i>
                        <span>Startups incubées</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/academy/startups/add.php">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter une startup</span>
                    </a>
                </li>
            </ul>
        </li>
        
        <!-- Golden Web TV -->
        <li>
            <a href="#webtvSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-tv"></i>
                <span>Golden Web TV</span>
            </a>
            <ul class="collapse list-unstyled" id="webtvSubmenu">
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/webtv/">
                        <i class="fas fa-list"></i>
                        <span>Toutes les émissions</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/webtv/add.php">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter une émission</span>
                    </a>
                </li>
            </ul>
        </li>
        
        <!-- Blog/Articles -->
        <li>
            <a href="#blogSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-blog"></i>
                <span>Blog/Articles</span>
            </a>
            <ul class="collapse list-unstyled" id="blogSubmenu">
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/blog/">
                        <i class="fas fa-list"></i>
                        <span>Tous les articles</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo SITE_URL; ?>/admin/blog/add.php">
                        <i class="fas fa-plus"></i>
                        <span>Ajouter un article</span>
                    </a>
                </li>
            </ul>
        </li>
        
        <!-- Contacts -->
        <li>
            <a href="<?php echo SITE_URL; ?>/admin/contacts/">
                <i class="fas fa-envelope"></i>
                <span>Messages de contact</span>
            </a>
        </li>
        
        <!-- Users -->
        <li>
            <a href="<?php echo SITE_URL; ?>/admin/users/">
                <i class="fas fa-users"></i>
                <span>Utilisateurs</span>
            </a>
        </li>
        
        <!-- Settings -->
        <li>
            <a href="<?php echo SITE_URL; ?>/admin/settings.php">
                <i class="fas fa-cog"></i>
                <span>Paramètres</span>
            </a>
        </li>
        <div class="d-flex">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline-light me-2">Acceuil</a>
                        <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-danger ">Déconnexion</a>
                    <!-- <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline-light me-2">Connexion</a>
                        <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary">Inscription</a>
                    <?php endif; ?> -->
                </div>
    </ul>
</nav>