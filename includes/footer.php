</main>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h5 class="mb-3">Golden Technology Corporate</h5>
                        <p class="mb-3">Innovation, Technologie et Formation pour un monde meilleur.</p>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/profile.php?id=10009207287882" class="text-white" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-white" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://vm.tiktok.com/ZMSbT25vN/" class="text-white" title="TikTok"><i class="fab fa-tiktok"></i></a>
                            <a href="https://www.facebook.com/profile.php?id=100095558824409" class="text-white" title="Facebook Business"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://whatsapp.com/channel/0029Vaz44H04IBHmIKmXt040" class="text-white" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="https://youtube.com/@goldentv-wg5it?si=2NzBkaOLINDPRBY0" class="text-white" title="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h5>Golden Technology</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo SITE_URL; ?>/golden-technology/telecom-informatique.php" class="text-white">Télécoms & Informatique</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-technology/intelligence-artificielle.php" class="text-white">Intelligence Artificielle</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-technology/video-surveillance.php" class="text-white">Vidéo Surveillance</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h5>Golden Academy</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo SITE_URL; ?>/golden-academy/formations-techniques.php" class="text-white">Formations Techniques</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-academy/formations-professionnelles.php" class="text-white">Formations Professionnelles</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-academy/incubateur.php" class="text-white">Incubateur</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-academy/intelligence-artificielle.php" class="text-white">IA Academy</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h5>Golden Web TV</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo SITE_URL; ?>/golden-webtv/" class="text-white">Émissions</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/golden-webtv/marketing-digital.php" class="text-white">Marketing Digital</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h5>Liens Utiles</h5>
                        <ul class="list-unstyled">
                            <li><a href="<?php echo SITE_URL; ?>/blog/" class="text-white">Blog</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/projets/" class="text-white">Nos Projets</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/about.php" class="text-white">À propos</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/contact.php" class="text-white">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <hr class="my-4 bg-light" style="opacity:0.2">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> Golden Technology Corporate. Tous droits réservés.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="#" class="text-white me-3">Politique de confidentialité</a>
                        <a href="#" class="text-white me-3">Conditions d'utilisation</a>
                        <a href="#" class="text-white">Plan du site</a>
                    </div>
                </div>
            </div>
        </footer>
        
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Custom JS -->
        <script src="<?php echo SITE_URL; ?>/assets/js/components.js"></script>
        <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
        
        <?php if (isset($custom_js)): ?>
            <script src="<?php echo SITE_URL; ?>/assets/js/<?php echo $custom_js; ?>"></script>
        <?php endif; ?>
    </body>
</html>