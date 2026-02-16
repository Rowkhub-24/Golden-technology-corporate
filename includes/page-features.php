<?php
// expects $page_features = [ ['img'=>'path','title'=>'','desc'=>''], ... ]
if (!isset($page_features) || !is_array($page_features) || count($page_features) === 0) {
    return;
}
?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h3 class="fw-bold">Que pouvez-vous faire sur cette page ?</h3>
                <p class="text-muted">Aperçu rapide des actions et sections importantes.</p>
            </div>
        </div>
        <div class="row g-3">
            <?php foreach ($page_features as $feature):
                $title = isset($feature['title']) ? $feature['title'] : '';
                $desc = isset($feature['desc']) ? $feature['desc'] : '';
                // Priorité : utiliser l'image fournie, sinon générer un SVG placeholder
                $img = isset($feature['img']) ? $feature['img'] : SITE_URL . '/assets/images/placeholder.svg';
                // Convertir les chemins relatifs en URL complète
                if (!preg_match('~^https?://~', $img)) {
                    $img = SITE_URL . '/' . ltrim($img, '/');
                }
            ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 hover-lift">
                    <div class="overflow-hidden" style="height: 200px;">
                        <img src="<?php echo $img; ?>" class="card-img-top img-fluid" alt="<?php echo htmlspecialchars($title); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($title); ?></h5>
                        <p class="card-text text-muted small"><?php echo htmlspecialchars($desc); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
