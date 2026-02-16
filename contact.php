<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Contactez-nous";
$custom_js = "contact.js";

// Traitement du formulaire de contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Le nom est requis";
    }
    
    if (empty($email)) {
        $errors[] = "L'email est requis";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }
    
    if (empty($subject)) {
        $errors[] = "Le sujet est requis";
    }
    
    if (empty($message)) {
        $errors[] = "Le message est requis";
    }
    
    if (empty($errors)) {
        // Insertion dans la base de données
        $sql = "INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
        
        if ($stmt->execute()) {
            $success_message = "Votre message a été envoyé avec succès. Nous vous contacterons bientôt.";
            
            // Envoi d'email (simplifié)
            $to = ADMIN_EMAIL;
            $email_subject = "Nouveau message de contact: $subject";
            $email_body = "Vous avez reçu un nouveau message de contact.\n\n".
                          "Nom: $name\n".
                          "Email: $email\n".
                          "Téléphone: $phone\n\n".
                          "Message:\n$message";
            $headers = "From: $email";
            
            mail($to, $email_subject, $email_body, $headers);
        } else {
            $error_message = "Une erreur s'est produite lors de l'envoi de votre message. Veuillez réessayer.";
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}

include 'includes/header.php';
?>

<!-- Contact Hero Section -->
<section class="contact-hero-section text-white" style="background-image: url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Contactez-nous</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Contact Content Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2 class="section-title mb-4">Envoyez-nous un message</h2>
                
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success"><?php echo cleanMessage($success_message); ?></div>
                <?php elseif (!empty($error_message)): ?>
                    <div class="alert alert-danger"><?php echo cleanMessage($error_message); ?></div>
                <?php endif; ?>
                
                <form id="contactForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" data-validate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nom complet <span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger"></span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Sujet <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message <span class="text-danger"></span></label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary hover-lift">Envoyer le message</button>
                </form>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title mb-4">Nos coordonnées</h2>
                
                <div class="card border-0 shadow-sm mb-4 hover-lift">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title">Adresse</h5>
                                <!-- <p class="card-text">123 Avenue de la Technologie, Plateau<br>Abidjan, Côte d'Ivoire </p> -->
                                <p class="card-text">République du Bénin, Pobè-Nord <br>A droite en quittant la BOA pour l'Arrondissement Central de Pobè précisement dans l'Ancienne Batiment de la PHARMACIE.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mb-4 hover-lift">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-phone-alt fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title">Téléphone</h5>
                                <p class="card-text">
                                    <a href="tel:+2290166363561" class="text-decoration-none">+229 01 66 36 35 61</a><br>
                                    <a href="tel:+2290160444447" class="text-decoration-none">+229 01 60 44 44 47</a><br>
                                    <a href="tel:+2290143416484" class="text-decoration-none">+229 01 43 41 64 84</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm mb-4 hover-lift">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-envelope fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title">Email</h5>
                                <p class="card-text">
                                    <a href="mailto:goldentechnology55@yahoo.com" class="text-decoration-none">atg_benin@yahoo.com</a><br>
                                    <a href="mailto:goldentechnology55@gmail.com" class="text-decoration-none">goldentechnology55@gmail.com</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card border-0 shadow-sm hover-lift">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title">Heures d'ouverture</h5>
                                <p class="card-text">
                                    <strong>Lundi - Vendredi:</strong> 8h00 - 18h00<br>
                                    <strong>Samedi:</strong> 9h00 - 13h00<br>
                                    <strong>Dimanche:</strong> Fermé
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container-fluid p-0">
        <iframe src="https://www.google.com/maps/place/Plateau+Department,+Benin/@7.1012149,1.4176448,9z/data=!3m1!4b1!4m6!3m5!1s0x103ad74887b3e3b5:0x4ce7cdd9d1b47302!8m2!3d7.3445141!4d2.539603!16zL20vMDg0cmow?hl=en&entry=ttu&g_ep=EgoyMDI2MDIxMS4wIKXMDSoASAFQAw%3D%3D" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<?php include 'includes/footer.php'; ?>