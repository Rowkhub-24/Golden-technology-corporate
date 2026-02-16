<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

echo "<h2>Insertion de données de test - Golden Technology Corporate</h2>\n<hr>\n";

// 1. Ajouter des cours pour Academy
echo "<h3>📚 Ajout des cours d'académie</h3>\n";
$courses = [
    ['Formation Python Avancé', 'Maîtrisez les concepts avancés de Python pour le développement d\'applications robustes.', 'assets/images/courses/course-1.svg', '40h', 45000, 'technologie', 'Jean Dupont', '2025-08-15'],
    ['IA et Machine Learning', 'Apprentissage des algorithmes de machine learning et applications pratiques en IA.', 'assets/images/courses/course-2.svg', '50h', 55000, 'IA', 'Marie Martin', '2025-09-01'],
    ['Web Development Fullstack', 'Du frontend au backend, devenez un développeur fullstack complet.', 'assets/images/courses/course-3.svg', '60h', 60000, 'technologie', 'Pierre Bernard', '2025-08-20'],
    ['Cloud Computing et DevOps', 'Maîtrisez AWS, Docker et les pratiques DevOps modernes.', 'assets/images/courses/course-1.svg', '35h', 50000, 'technologie', 'Sophie Leclerc', '2025-09-10'],
    ['Cyber Sécurité Fondamentale', 'Les bases essentielles pour protéger les systèmes informatiques.', 'assets/images/courses/course-2.svg', '30h', 40000, 'professionnel', 'Marc Vincent', '2025-08-25'],
    ['Entrepreneur Tech', 'De l\'idée au lancement: créez votre startup technologique.', 'assets/images/courses/course-3.svg', '20h', 35000, 'incubateur', 'Luc Rossi', '2025-09-05'],
];

foreach ($courses as $course) {
    $sql = "INSERT INTO academy_courses (title, description, image, duration, price, category, instructor, start_date, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssssdiss', $course[0], $course[1], $course[2], $course[3], $course[4], $course[5], $course[6], $course[7]);
        $stmt->execute();
        echo "✓ Cours: " . $course[0] . "<br>\n";
        $stmt->close();
    }
}

// 2. Ajouter des contenus WebTV
echo "<h3>📺 Ajout des contenus WebTV</h3>\n";
$webtvs = [
    ['Webinaire: L\'IA au service de l\'entreprise', 'Découvrez comment l\'intelligence artificielle transforme les processus métier.', 'assets/images/webtv/thumb-1.svg', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'nouveau', '2025-07-20'],
    ['Interview: Entrepreneur Innovant', 'Rencontre avec un fondateur d\'une startup technologique en croissance.', 'assets/images/webtv/thumb-2.svg', 'https://www.youtube.com/embed/9bZkp7q19f0', 'interview', '2025-07-18'],
    ['Tutoriel: Configuration AWS Cloud', 'Guide complet pour configurer votre première infrastructure sur AWS.', 'assets/images/webtv/thumb-3.svg', 'https://www.youtube.com/embed/xfBWk4nw440', 'tutoriel', '2025-07-15'],
    ['Marketing Digital 2025: Tendances', 'Les stratégies marketing qui dominent en 2025.', 'assets/images/webtv/thumb-1.svg', 'https://www.youtube.com/embed/V7ScGV5128A', 'marketing', '2025-07-19'],
    ['Cybersécurité: Protégez vos données', 'Conseils pratiques pour sécuriser votre infrastructure IT.', 'assets/images/webtv/thumb-2.svg', 'https://www.youtube.com/embed/aqz-KE-bpKQ', 'tutoriel', '2025-07-17'],
    ['Lancement du nouveau produit', 'Présentation du nouveau service de consulting IT de Golden Technology.', 'assets/images/webtv/thumb-3.svg', 'https://www.youtube.com/embed/j0OHwSxHi8w', 'nouveau', '2025-07-21'),
];

foreach ($webtvs as $webtv) {
    $sql = "INSERT INTO webtv_content (title, description, image, video_url, category, publish_date, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssssss', $webtv[0], $webtv[1], $webtv[2], $webtv[3], $webtv[4], $webtv[5]);
        $stmt->execute();
        echo "✓ WebTV: " . $webtv[0] . "<br>\n";
        $stmt->close();
    }
}

// 3. Ajouter des articles de blog
echo "<h3>📰 Ajout des articles de blog</h3>\n";
$articles = [
    ['Les 5 tendances tech de 2025', 'tendances-tech-2025', 'Découvrez les 5 technologies qui vont transformer le secteur IT en 2025: IA, Cloud, Cybersécurité, Web3 et IoT.', 'Résumé des principales tendances technologiques', 1, 'technologie', 'assets/images/blog/article-1.svg', '2025-07-20'],
    ['Comment transformer votre entreprise avec l\'IA', 'ia-transformation-entreprise', 'Guide pratique pour intégrer l\'intelligence artificielle dans vos processus métier.', 'Comment l\'IA peut améliorer votre productivité', 1, 'innovation', 'assets/images/blog/article-2.svg', '2025-07-19'],
    ['Cybersécurité: les risques en 2025', 'cybersecurite-risques-2025', 'Analyse des principales menaces cybernétiques et comment les prévenir.', 'Guide de sécurité informatique', 1, 'technologie', 'assets/images/blog/article-3.svg', '2025-07-18'),
    ['Stratégies de marketing digital efficaces', 'strategie-marketing-digital', 'Conseils pour optimiser votre présence digitale et augmenter vos conversions.', 'Guide complet du marketing digital', 1, 'actualite', 'assets/images/blog/article-1.svg', '2025-07-17'],
    ['L\'importance du cloud computing', 'importance-cloud-computing', 'Pourquoi migrer vers le cloud est devenu incontournable pour les entreprises.', 'Cloud computing pour la transformation numérique', 1, 'technologie', 'assets/images/blog/article-2.svg', '2025-07-16'],
];

foreach ($articles as $article) {
    $sql = "INSERT INTO articles (title, slug, content, excerpt, author_id, category, image_path, published_at, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('sssisss', $article[0], $article[1], $article[2], $article[3], $article[4], $article[5], $article[6], $article[7]);
        $stmt->execute();
        echo "✓ Article: " . $article[0] . "<br>\n";
        $stmt->close();
    }
}

// 4. Ajouter des projets clients
echo "<h3>🎯 Ajout des projets clients</h3>\n";
$projects = [
    ['Plateforme SaaS Cloud', 'plateforme-saas-cloud', 'Développement d\'une plateforme SaaS complète avec architecture cloud scalable.', 1, 'TechCorp SA', '2025-06-15', 'assets/images/projects/project-1.svg'],
    ['Sécurisation Infrastructure IT', 'securisation-infrastructure', 'Audit et sécurisation complète de l\'infrastructure informatique d\'une banque.', 5, 'Banque Nationale', '2025-05-20', 'assets/images/projects/project-2.svg'],
    ['Implémentation IA Marketing', 'ia-marketing-implementation', 'Système de recommandation IA pour plateforme e-commerce.', 2, 'E-commerce Plus', '2025-07-10', 'assets/images/projects/project-3.svg'],
    ['Réseau Vidéosurveillance', 'reseau-videosurveillance', 'Installation d\'un réseau de vidéosurveillance haute résolution pour complexe commercial.', 3, 'Shopping Center Ltd', '2025-04-30', 'assets/images/projects/project-1.svg'],
];

foreach ($projects as $project) {
    $sql = "INSERT INTO projects (title, slug, description, tech_service_id, client_name, project_date, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('sssisss', $project[0], $project[1], $project[2], $project[3], $project[4], $project[5], $project[6]);
        $stmt->execute();
        echo "✓ Projet: " . $project[0] . "<br>\n";
        $stmt->close();
    }
}

// 5. Ajouter des startups incubées
echo "<h3>🚀 Ajout des startups incubées</h3>\n";
$startups = [
    ['DataFlow AI', 'dataflow-ai', 'Plateforme de gestion de flux de données avec IA pour ETL intelligent.', 'Ahmed Hassan', '2024-01-15', 'https://dataflow-ai.tech', 'assets/images/startups/dataflow.svg', 'gradué'],
    ['CloudSecure Pro', 'cloudsecure-pro', 'Solution de sécurité cloud pour les PME en transformation numérique.', 'Fatima Ndiaye', '2024-06-20', 'https://cloudsecure-pro.tech', 'assets/images/startups/cloudsecure.svg', 'en_incubation'],
    ['MarketingBot', 'marketingbot', 'Chatbot IA pour automatisation du marketing et service client.', 'Pierre Lefevre', '2025-01-10', 'https://marketingbot.ai', 'assets/images/startups/marketingbot.svg', 'en_incubation'],
    ['VideoGuard', 'videoguard', 'Système de vidéosurveillance intelligente avec reconnaissance faciale.', 'Kofi Mensah', '2023-08-05', 'https://videoguard-tech.com', 'assets/images/startups/videoguard.svg', 'gradué'],
];

foreach ($startups as $startup) {
    $sql = "INSERT INTO startups (name, slug, description, founder, launch_date, website_url, logo_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssssssss', $startup[0], $startup[1], $startup[2], $startup[3], $startup[4], $startup[5], $startup[6], $startup[7]);
        $stmt->execute();
        echo "✓ Startup: " . $startup[0] . " (" . $startup[7] . ")<br>\n";
        $stmt->close();
    }
}

// 6. Ajouter des abonnés
echo "<h3>📧 Ajout des abonnés</h3>\n";
$subscribers = [
    'contact@entreprise1.com',
    'info@societe2.fr',
    'admin@company3.net',
    'hello@startup4.tech',
    'support@client5.com',
];

foreach ($subscribers as $email) {
    $sql = "INSERT INTO subscribers (email, subscribed_at) VALUES (?, NOW())";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('s', $email);
        $stmt->execute();
        echo "✓ Abonné: " . $email . "<br>\n";
        $stmt->close();
    }
}

// 7. Ajouter des messages de contact
echo "<h3>💬 Ajout des messages de contact</h3>\n";
$contacts = [
    ['Karim Diouf', 'karim@email.com', '+221 77 123 4567', 'Devis pour projet IA', 'Je souhaite obtenir un devis pour un projet d\'implémentation d\'IA dans notre entreprise.', 'nouveau'],
    ['Sophie Leclerc', 'sophie@company.fr', '+33 1 23 45 67 89', 'Formation cybersécurité', 'Nous serions intéressés par une formation en cybersécurité pour nos équipes.', 'en_cours'],
    ['John Smith', 'john@globalcorp.com', '+1 555 123 4567', 'Partnership opportunity', 'Intéressé pour discuter d\'un partenariat stratégique.', 'nouveau'],
];

foreach ($contacts as $contact) {
    $sql = "INSERT INTO contacts (name, email, phone, subject, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $db->getConnection()->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssssss', $contact[0], $contact[1], $contact[2], $contact[3], $contact[4], $contact[5]);
        $stmt->execute();
        echo "✓ Contact: " . $contact[0] . " - " . $contact[3] . "<br>\n";
        $stmt->close();
    }
}

echo "<hr>\n";
echo "<p style='color:green; font-weight:bold;'>✓ Toutes les données de test ont été insérées avec succès!</p>\n";
echo "<p style='font-size:14px;'>Les pages suivantes ont maintenant des données:</p>\n";
echo "<ul>\n";
echo "<li>📚 <a href='golden-academy/index.php'>Académie</a> - 6 cours</li>\n";
echo "<li>📺 <a href='golden-webtv/index.php'>WebTV</a> - 6 vidéos</li>\n";
echo "<li>📰 <a href='blog/index.php'>Blog</a> - 5 articles</li>\n";
echo "<li>🎯 <a href='golden-technology/index.php'>Projets</a> - 4 projets clients</li>\n";
echo "<li>🚀 <a href='golden-academy/incubateur.php'>Incubateur</a> - 4 startups</li>\n";
echo "<li>📧 <a href='admin/contacts/index.php'>Admin Contacts</a> - 3 messages</li>\n";
echo "</ul>\n";
echo "<p style='color:orange; font-weight:bold;'>⚠️ N'oubliez pas de supprimer ce fichier (insert_test_data.php) après vérification!</p>\n";
?>
