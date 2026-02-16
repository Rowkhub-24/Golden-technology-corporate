<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$page_title = "Conditions d'utilisation";
include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Conditions d'utilisation</h1>
        <p>Bienvenue sur <?php echo SITE_NAME; ?>. En utilisant ce site, vous acceptez les conditions suivantes :</p>
        <h2>1. Objet du site</h2>
        <p>Le site <?php echo SITE_NAME; ?> a pour objet de fournir des informations, des services et des contenus relatifs à ses activités.</p>
        <h2>2. Accès au site</h2>
        <p>L'accès au site est gratuit. Certains services peuvent nécessiter la création d'un compte utilisateur. Vous vous engagez à fournir des informations exactes lors de votre inscription.</p>
        <h2>3. Propriété intellectuelle</h2>
        <p>Tous les contenus présents sur le site (textes, images, logos, etc.) sont protégés par le droit d'auteur. Toute reproduction ou utilisation sans autorisation est interdite.</p>
        <h2>4. Responsabilités</h2>
        <p>Le site <?php echo SITE_NAME; ?> s'efforce de fournir des informations exactes, mais ne saurait être tenu responsable des erreurs, omissions ou indisponibilités du service.</p>
        <h2>5. Données personnelles</h2>
        <p>Les données collectées lors de l'inscription ou de l'utilisation du site sont traitées conformément à notre politique de confidentialité. Vous disposez d'un droit d'accès, de rectification et de suppression de vos données.</p>
        <h2>6. Liens externes</h2>
        <p>Le site peut contenir des liens vers d'autres sites. <?php echo SITE_NAME; ?> n'est pas responsable du contenu de ces sites tiers.</p>
        <h2>7. Modification des conditions</h2>
        <p>L'équipe de <?php echo SITE_NAME; ?> se réserve le droit de modifier ces conditions à tout moment. Les utilisateurs seront informés des modifications importantes.</p>
        <h2>8. Loi applicable</h2>
        <p>Les présentes conditions sont régies par la loi en vigueur dans le pays d'exploitation du site.</p>
        <p>Pour toute question, contactez-nous via la page <a href="contact.php">Contact</a>.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?> 