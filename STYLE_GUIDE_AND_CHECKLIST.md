# Guide de Style & Checklist de Conversion Bootstrap

## 📋 Vue d'ensemble
Ce guide documente les standards Bootstrap appliqués au projet Golden Technology Corporate. Utilise-le pour convertir ou créer des pages rapidement et de façon cohérente.

---

## 1. Architecture CSS

### Fichiers CSS principaux
- **`assets/css/style.css`** : Thème public (variables, typographie, composants)
- **`assets/css/admin.css`** : Thème admin (sidebar, gradients, tables)
- **`assets/css/animations.css`** : Animations réutilisables (ripple, fade, pulse, etc.)

### CDN Bootstrap & dépendances
```html
<!-- Inclus dans includes/header.php -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">

<!-- Footer inclut JS et composants -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo SITE_URL; ?>/assets/js/components.js"></script>
```

---

## 2. Variables CSS (Thème)

Définies dans `:root` de `assets/css/style.css` :

```css
:root {
  /* Couleurs primaires */
  --golden: #D3B327;
  --golden-light: #F5DB68;
  --dark: #1a1a1a;
  --text: #333333;
  --text-muted: #666666;
  --light-bg: #f8f9fa;
  
  /* Espacements */
  --spacing: 1rem;
  --spacing-lg: 2rem;
  --spacing-xl: 3rem;
  
  /* Typographie */
  --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  --font-size-base: 1rem;
  --font-size-lg: 1.25rem;
  --font-size-xl: 1.5rem;
  --font-size-xxl: 2rem;
}
```

---

## 3. Composants réutilisables

### 3.1 Hero Section
**Usage** : En-tête de page principal avec gradient et breadcrumb

```php
<section class="hero-section text-white" style="background-image: linear-gradient(rgba(211, 179, 39, 0.7), rgba(211, 179, 39, 0.7)), url('<?php echo SITE_URL; ?>/assets/images/hero-bg.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Titre de la page</h1>
        <p class="lead mb-4" data-animate>Sous-titre ou description</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Page actuelle</li>
            </ol>
        </nav>
    </div>
</section>
```

**Classes clés** :
- `.hero-section` : Conteneur principal
- `.text-gradient` : Texte dégradé or/blanc
- `data-animate` : Déclenche les animations au scroll
- `.breadcrumb` : Navigation hiérarchique

---

### 3.2 Cards animées
**Usage** : Afficher du contenu structuré (services, articles, cours)

```php
<div class="card h-100 border-0 shadow-sm card-animated hover-lift">
    <img src="<?php echo SITE_URL; ?>/assets/images/.../.svg" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title text-gradient">Titre du contenu</h5>
        <p class="card-text flex-grow-1">Description courte...</p>
        <a href="#" class="btn btn-outline-primary mt-auto hover-lift">En savoir plus</a>
    </div>
</div>
```

**Classes clés** :
- `.card-animated` : Animation d'entrée
- `.hover-lift` : Effet de levage au survol
- `.text-gradient` : Titre avec dégradé
- `.d-flex flex-column` : Layout flexbox vertical
- `.flex-grow-1` : Fait que le contenu grandit pour pousser le bouton vers le bas

---

### 3.3 Section avec titre
**Usage** : Titre et sous-titre centrés pour une section

```html
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Nos Services</h2>
            <p class="section-subtitle">Découvrez nos solutions</p>
        </div>
        <!-- Contenu ici -->
    </div>
</section>
```

**Classes clés** :
- `.section-header` : Wrapper avec centre
- `.section-title` : H2 formatée
- `.section-subtitle` : Texte muted

---

### 3.4 Feature Cards (Images explicatives)
**Usage** : Afficher ce qu'on peut faire sur une page avec images

```php
<?php
$page_features = [
    ['img' => 'assets/images/services/consulting.svg', 'title' => 'Services', 'desc' => 'Découvrez nos solutions...'],
    ['img' => 'assets/images/courses/course-1.svg', 'title' => 'Formations', 'desc' => 'Inscrivez-vous à...'],
    ['img' => 'assets/images/webtv/thumb-1.svg', 'title' => 'WebTV', 'desc' => 'Regardez nos émissions...'],
];
include 'includes/page-features.php';
?>
```

**Include** : `includes/page-features.php` génère une grille 3 colonnes avec images SVG

---

### 3.5 Boutons
**Usage** : Actions primaires et secondaires

```html
<!-- Primaire -->
<a href="#" class="btn btn-primary">Action primaire</a>

<!-- Outline -->
<a href="#" class="btn btn-outline-primary">Action secondaire</a>

<!-- Groupés -->
<div class="btn-group btn-group-sm" role="group">
    <a href="#" class="btn btn-primary"><i class="fas fa-edit"></i></a>
    <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>
</div>

<!-- Avec hover-lift -->
<a href="#" class="btn btn-primary hover-lift">Clique-moi</a>
```

---

### 3.6 Alertes
**Usage** : Messages de succès, erreur, info

```php
<?php if (!empty($success_message)): ?>
    <div class="alert alert-success"><?php echo cleanMessage($success_message); ?></div>
<?php endif; ?>

<?php if (!empty($error_message)): ?>
    <div class="alert alert-danger"><?php echo cleanMessage($error_message); ?></div>
<?php endif; ?>
```

**Classes** : `.alert-success`, `.alert-danger`, `.alert-info`, `.alert-warning`

---

## 4. Animations CSS

Définies dans `assets/css/animations.css`. Utilisez `data-animate` pour déclencher :

### Classes d'animation
```css
.fade-in { animation: fadeIn 0.6s ease-in-out; }
.slide-in { animation: slideIn 0.6s ease-out; }
.pulse { animation: pulse 2s infinite; }
.ripple { animation: ripple 0.6s ease-out; }
```

### Utilisation
```html
<h1 data-animate>Texte qui anime au scroll</h1>
<div class="card fade-in">Carte qui fade au chargement</div>
```

---

## 5. Utilitaires JS (assets/js/components.js)

### Fonctions disponibles
```javascript
window.AppComponents = {
  smoothScroll(),          // Scroll lisse
  lazyLoadImages(),         // Chargement lazy des images
  newsletterForm(),         // Gestion du formulaire newsletter
  showNotification(msg),    // Afficher une notification
  debounce(fn, wait),       // Anti-throttle
  copyToClipboard(text)     // Copier au presse-papiers
}
```

### Exemple d'utilisation
```html
<form id="newsletterForm">
    <input type="email" placeholder="Votre email" required>
    <button type="submit">S'abonner</button>
</form>
```

---

## 6. Modèle de page complète

```php
<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Nom de la page";
// Charger les données nécessaires
$data = getData();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-white" style="background-image: linear-gradient(rgba(211, 179, 39, 0.7), rgba(211, 179, 39, 0.7)), url('<?php echo SITE_URL; ?>/assets/images/hero-bg.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Titre</h1>
        <p class="lead mb-4" data-animate>Description</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Page</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Main Content Section -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Contenu principal</h2>
            <p class="section-subtitle">Sous-titre</p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($data as $item): ?>
            <div class="col-lg-4 col-md-6 mb-4" data-animate>
                <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                    <img src="<?php echo SITE_URL; ?>/<?php echo $item['image']; ?>" class="card-img-top" alt="<?php echo $item['title']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-gradient"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>...</p>
                        <a href="<?php echo $item['link']; ?>" class="btn btn-outline-primary mt-auto hover-lift">En savoir plus</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Feature Cards (optionnel) -->
<?php
$page_features = [
    ['img' => 'assets/images/.../section1.svg', 'title' => 'Section 1', 'desc' => 'Description...'],
    ['img' => 'assets/images/.../section2.svg', 'title' => 'Section 2', 'desc' => 'Description...'],
    ['img' => 'assets/images/.../section3.svg', 'title' => 'Section 3', 'desc' => 'Description...'],
];
include 'includes/page-features.php';
?>

<?php include 'includes/footer.php'; ?>
```

---

## 7. Checklist de conversion/création de page

### ✅ Structure HTML
- [ ] Inclure `includes/header.php` au début
- [ ] Inclure `includes/footer.php` à la fin
- [ ] Vérifier que `$page_title` est défini

### ✅ Hero Section
- [ ] Présent et stylisé (gradient + image)
- [ ] Titre avec `.text-gradient`
- [ ] Breadcrumb avec navigation
- [ ] Data-animate sur titres

### ✅ Contenu principal
- [ ] Section header avec titre et sous-titre
- [ ] Grid responsive (col-lg-4, col-md-6, mb-4)
- [ ] Cards avec `.card-animated` et `.hover-lift`
- [ ] Images avec `object-fit: cover` et hauteur fixe

### ✅ Feature Cards (si applicable)
- [ ] `$page_features` défini avec img/title/desc
- [ ] Appel à `includes/page-features.php`
- [ ] Images en chemins relatifs (assets/images/...)

### ✅ CSS & JS
- [ ] Classe `.text-gradient` sur les titres importants
- [ ] `data-animate` sur les éléments à animer
- [ ] Boutons avec `.hover-lift` si applicable
- [ ] Utiliser `.shadow-sm` pour cartes

### ✅ Admin pages
- [ ] Inclure `includes/admin-sidebar.php`
- [ ] Utiliser `.admin-container` et `.admin-content`
- [ ] Titres avec `.admin-title`
- [ ] Tableaux avec `.table-bordered`
- [ ] Boutons groupés avec `.btn-group`

### ✅ Validation finale
- [ ] `php -l` sans erreurs
- [ ] Rechargement de la page (verifier affichage)
- [ ] Vérifier responsivité (mobile/tablet/desktop)
- [ ] Vérifier console JS (aucune erreur rouge)

---

## 8. Classes utilitaires Bootstrap disponibles

```html
<!-- Spacing -->
<div class="p-3 m-2 mb-4 mt-5">...</div>

<!-- Text -->
<p class="fw-bold text-center text-muted">...</p>
<h1 class="display-4 text-gradient">...</h1>

<!-- Flexbox -->
<div class="d-flex justify-content-between align-items-center">...</div>

<!-- Grid -->
<div class="row g-3">
    <div class="col-12 col-md-6 col-lg-4">...</div>
</div>

<!-- Opacity & Colors -->
<div class="bg-light text-dark opacity-75">...</div>
<div class="bg-primary text-white">...</div>

<!-- Shadows -->
<div class="shadow-sm">Léger</div>
<div class="shadow">Normal</div>
```

---

## 9. Chemins d'images recommandés

```
assets/images/
├── services/        → Images services (consulting.svg, network.svg, etc.)
├── courses/         → Images formations (course-1.svg)
├── blog/            → Images blog (thumb-tech.svg, thumb-marketing.svg)
├── academy/         → Images academy (classroom.svg, incubator.svg, mentors.svg)
├── webtv/           → Images webtv (studio.svg, highlights.svg, etc.)
└── admin/           → Images admin (services-dashboard.svg, courses-add.svg, etc.)
```

**Utilisation** :
```php
// Pages publiques (racine)
<img src="assets/images/services/consulting.svg" alt="...">

// Pages dans sous-dossiers (blog/, golden-*/,  etc)
<img src="../assets/images/services/consulting.svg" alt="...">

// Pages admin (admin/**/*)
<img src="../../../assets/images/admin/services-dashboard.svg" alt="...">
```

---

## 10. Raccourcis & tips

### Créer un formulaire Bootstrap
```html
<form method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
```

### Créer une table admin
```html
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Colonne 1</th>
            <th>Colonne 2</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><?php echo $item['col1']; ?></td>
            <td><?php echo $item['col2']; ?></td>
            <td>
                <div class="btn-group btn-group-sm">
                    <a href="#" class="btn btn-primary"><i class="fas fa-edit"></i></a>
                    <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
```

### Centrer un contenu
```html
<!-- Horizontal -->
<div class="text-center">Centré</div>

<!-- Flexbox (h et v) -->
<div class="d-flex justify-content-center align-items-center" style="height: 300px;">
    Centré verticalement et horizontalement
</div>

<!-- Grid centering -->
<div class="row">
    <div class="col-6 mx-auto">Colonne centrée</div>
</div>
```

---

## 11. Fonctions PHP réutilisables

Disponibles dans `includes/functions.php` :

```php
// Nettoyage
cleanMessage($text)          // Échappe le HTML
sanitizeInput($input)        // Nettoie les entrées
html_decode($text)           // Décode les entités HTML

// Requêtes DB
getServices($limit)          // Récupère services
getLatestCourses($limit)     // Récupère formations
getWebTVContent($limit)      // Récupère contenu WebTV
getArticles($limit)          // Récupère articles

// Authentification
isAdmin()                    // Vérifie si user est admin
redirect($url)               // Redirection sécurisée
```

---

## 📝 Exemple complet : Créer une nouvelle page publique

1. **Créer le fichier** : `ma-page.php`

2. **Ajouter le code**:
```php
<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$page_title = "Ma nouvelle page";
$items = getServices(6);  // ou autre données

include 'includes/header.php';
?>

<section class="hero-section text-white" style="background-image: linear-gradient(rgba(211, 179, 39, 0.7), rgba(211, 179, 39, 0.7)), url('<?php echo SITE_URL; ?>/assets/images/hero-bg.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3 text-gradient" data-animate>Ma Page</h1>
        <p class="lead mb-4" data-animate>Une description accrocheuse</p>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Accueil</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Ma page</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Contenu</h2>
            <p class="section-subtitle">Description du contenu</p>
        </div>
        <div class="row g-4">
            <?php foreach ($items as $item): ?>
            <div class="col-lg-4 col-md-6" data-animate>
                <div class="card h-100 border-0 shadow-sm card-animated hover-lift">
                    <img src="<?php echo SITE_URL; ?>/<?php echo $item['image']; ?>" class="card-img-top" alt="<?php echo $item['title']; ?>" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-gradient"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars($item['description']); ?></p>
                        <a href="#" class="btn btn-outline-primary mt-auto hover-lift">Détails</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$page_features = [
    ['img' => 'assets/images/services/consulting.svg', 'title' => 'Feature 1', 'desc' => 'Description 1'],
    ['img' => 'assets/images/services/network.svg', 'title' => 'Feature 2', 'desc' => 'Description 2'],
    ['img' => 'assets/images/services/security.svg', 'title' => 'Feature 3', 'desc' => 'Description 3'],
];
include 'includes/page-features.php';
?>

<?php include 'includes/footer.php'; ?>
```

3. **Valider** :
```bash
php -l ma-page.php
```

4. **Accéder** : `http://localhost/Golden%20Technology%20Corporate/ma-page.php`

---

## 🎨 Couleurs principales

```
Gold (primaire)     : #D3B327
Gold clair          : #F5DB68
Bleu accent         : #0066cc
Vert succès         : #28a745
Orange alerte       : #ffc107
Noir                : #1a1a1a
Texte               : #333333
Texte muted         : #666666
Fond clair          : #f8f9fa
```

---

## 📞 Support rapide

**Erreurs fréquentes** :
- Images non affichées → Vérifier chemins relatifs (../ manquants ?)
- Styling cassé → Vérifier que `includes/header.php` est inclus
- Animations non déclenchées → Ajouter `data-animate` + inclure `components.js`
- Breadcrumb cassé → Vérifier que les liens `href` sont corrects

**Besoin de help** ? Consulte les pages existantes (index.php, blog/index.php) comme templates.

