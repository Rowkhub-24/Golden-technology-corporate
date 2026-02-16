<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Vérifier la présence de l'ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('<div style="margin:2rem;">ID d\'émission invalide.</div>');
}
$id = (int)$_GET['id'];

// Connexion à la base de données
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}

// Récupérer l'émission
$stmt = $pdo->prepare('SELECT * FROM webtv_content WHERE id = ?');
$stmt->execute([$id]);
$content = $stmt->fetch();

if (!$content) {
    die('<div style="margin:2rem;">Émission introuvable.</div>');
}

$page_title = htmlspecialchars($content['title']);
$custom_css = ['webtv.css'];
include '../includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <h1 class="card-title mb-3"><?= htmlspecialchars($content['title']) ?></h1>
                    <div class="mb-2 text-muted">
                        <span class="badge bg-secondary">Catégorie : <?= htmlspecialchars($content['category']) ?></span>
                        <span class="ms-2">Diffusé le : <?= htmlspecialchars($content['publish_date']) ?></span>
                    </div>
                    <p class="card-text mb-4"><?= nl2br(htmlspecialchars($content['description'])) ?></p>
                    <div class="mb-4">
                        <?php
                        $video_url = $content['video_url'];
                        // Si c'est un lien YouTube ou Vimeo
                        if (preg_match('~(youtube\.com|youtu\.be|vimeo\.com)~i', $video_url)) {
                            // YouTube
                            if (preg_match('~youtu(?:\.be|be\.com)/(?:watch\?v=)?([\w-]{11})~i', $video_url, $m)) {
                                $yt_id = $m[1];
                                echo '<div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/' . $yt_id . '" frameborder="0" allowfullscreen></iframe></div>';
                            }
                            // Vimeo
                            elseif (preg_match('~vimeo\.com/(\d+)~', $video_url, $m)) {
                                $vimeo_id = $m[1];
                                echo '<div class="ratio ratio-16x9"><iframe src="https://player.vimeo.com/video/' . $vimeo_id . '" frameborder="0" allowfullscreen></iframe></div>';
                            }
                            else {
                                echo '<a href="' . htmlspecialchars($video_url) . '" target="_blank">Voir la vidéo</a>';
                            }
                        }
                        // Si c'est un fichier local (upload)
                        elseif (preg_match('~\.(mp4|webm|ogg)$~i', $video_url)) {
                            echo '<video controls class="w-100" style="max-height:480px;"><source src="' . htmlspecialchars($video_url) . '" type="video/mp4">Votre navigateur ne supporte pas la vidéo.</video>';
                        } else {
                            echo '<a href="' . htmlspecialchars($video_url) . '" target="_blank">Voir la vidéo</a>';
                        }
                        ?>
                    </div>
                    <a href="index.php" class="btn btn-secondary">Retour à la liste</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?> 