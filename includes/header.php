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
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/images/logo.png" type="image/png">
</head>
<body>
                <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                    <div class="container">
                        <a class="navbar-brand d-flex align-items-center" href="<?php echo SITE_URL; ?>">
                            <img src="<?php echo SITE_URL; ?>/assets/images/GOLDEN TECHNOLOGY.png" alt="Golden Technology Corporate" height="40" class="me-2">
                            <span class="d-none d-lg-inline text-gradient fw-bold"></span>
                        </a>

                        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav me-auto">
                                <li class="nav-item bg-">
                                    <a class="nav-link text-light" href="<?php echo SITE_URL; ?>">Accueil</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle text-light" href="#" id="goldenTechDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Golden Technology
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-technology/telecom-informatique.php">Ingénierie Télécoms & Informatique</a></li>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-technology/intelligence-artificielle.php">Intelligence Artificielle</a></li>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-technology/video-surveillance.php">Vidéo Surveillance</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link text-light dropdown-toggle" href="#" id="academyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Golden Academy
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-academy/formations-techniques.php">Formations Techniques</a></li>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-academy/formations-professionnelles.php">Formations Professionnelles</a></li>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-academy/incubateur.php">Incubateur</a></li>
                                        <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/golden-academy/intelligence-artificielle.php">IA Academy</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-light" href="<?php echo SITE_URL; ?>/golden-webtv/">Golden Web TV</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-light" href="<?php echo SITE_URL; ?>/blog/">Blog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-light" href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
                                </li>
                            </ul>

                            <div class="d-flex">
                                <?php if (isLoggedIn()): ?>
                                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-outline-primary me-2">Dashboard</a>
                                    <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-danger">Déconnexion</a>
                                <?php else: ?>
                                    <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline-primary me-2">Connexion</a>
                                    <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary">Inscription</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </nav>