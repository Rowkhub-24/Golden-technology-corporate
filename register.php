<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Inscription";

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);
    $confirm_password = sanitizeInput($_POST['confirm_password']);
    $full_name = sanitizeInput($_POST['full_name']);
    
    // Validation
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Le nom d'utilisateur est requis";
    } elseif (strlen($username) < 4) {
        $errors[] = "Le nom d'utilisateur doit contenir au moins 4 caractères";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est requis";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }
    
    if (empty($password)) {
        $errors[] = "Le mot de passe est requis";
    } elseif (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    if (empty($errors)) {
        // Vérifier si l'utilisateur existe déjà
        $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error_message = "Ce nom d'utilisateur ou email est déjà utilisé";
        } else {
            // Hasher le mot de passe
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insérer le nouvel utilisateur
            $sql = "INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'subscriber')";
            $stmt = $db->prepare($sql);
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
            
            if ($stmt->execute()) {
                $success_message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                
                // Envoyer un email de bienvenue (simplifié)
                $to = $email;
                $subject = "Bienvenue sur " . SITE_NAME;
                $message = "Bonjour $full_name,\n\nMerci de vous être inscrit sur " . SITE_NAME . ".\n\nVous pouvez maintenant vous connecter avec vos identifiants.\n\nCordialement,\nL'équipe " . SITE_NAME;
                $headers = "From: " . SITE_EMAIL;
                
                // mail($to, $subject, $message, $headers); // Commented out to avoid mail() error
            } else {
                $error_message = "Une erreur s'est produite lors de l'inscription. Veuillez réessayer.";
            }
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

include 'includes/header.php';
?>

<!-- Register Hero Section -->
<section class="register-hero-section text-white" style="background: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center; padding: 120px 0;">
    <div class="container">
        <center><h1 class="display-4 fw-bold mb-3">Inscription</h1></center>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Inscription</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Register Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4 text-light">Créez votre compte</h2>
                        
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success"><?php echo cleanMessage($success_message); ?></div>
                        <?php elseif (!empty($error_message)): ?>
                            <div class="alert alert-danger"><?php echo cleanMessage($error_message); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label text-light">Nom complet</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label text-light">Nom d'utilisateur</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label text-light">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label text-light">Mot de passe</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label text-light">Confirmez le mot de passe</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                </div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required> 
                                <label class="form-check-label text-light" for="terms"> J'accepte les <a href="<?php echo SITE_URL; ?>/terms.php">conditions d'utilisation</a></label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 text-light">S'inscrire</button>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center ">
                            <p class="text-light">Vous avez déjà un compte ? <a href="<?php echo SITE_URL; ?>/login.php">Connectez-vous</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>