<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Mot de passe oublié";
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = sanitizeInput($_POST['email']);
	if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
		// Ici on pourrait créer un token et envoyer un email. Pour l'instant on affiche un message.
		$message = 'Si cet email existe dans notre base, vous recevrez un lien pour réinitialiser votre mot de passe.';
	} else {
		$message = 'Veuillez saisir une adresse email valide.';
	}
}

include 'includes/header.php';
?>

<section class="text-white" style="background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('<?php echo SITE_URL; ?>/assets/images/hero-bg.svg'); background-size: cover; background-position: center; padding: 100px 0;">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-md-6">
				<div class="card shadow-sm border-0">
					<div class="card-body p-4">
						<h3 class="mb-3">Mot de passe oublié</h3>
						<?php if (!empty($message)): ?>
							<div class="alert alert-info"><?php echo cleanMessage($message); ?></div>
						<?php endif; ?>

						<form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
							<div class="mb-3">
								<label for="email" class="form-label">Adresse email</label>
								<input type="email" id="email" name="email" class="form-control" required>
							</div>
							<button class="btn btn-primary w-100" type="submit">Recevoir le lien de réinitialisation</button>
						</form>
						<div class="text-center mt-3">
							<a href="<?php echo SITE_URL; ?>/login.php">Retour à la connexion</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php include 'includes/footer.php'; ?>