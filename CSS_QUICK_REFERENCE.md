<!-- QUICK REFERENCE - Classes CSS Bootstrap Améliorées -->

# 🎨 Quick Reference - Classes CSS Principales

## 🎬 Animations d'entrée

```html
<!-- Slide Down -->
<h1 class="animate-slide-down">Mon titre</h1>

<!-- Slide Up avec délai -->
<p class="animate-slide-up delay-2">Mon texte</p>

<!-- Fade In -->
<img class="animate-fade delay-1" src="image.jpg" alt="">

<!-- Scale In (zoom) -->
<div class="animate-scale">Contenu</div>

<!-- Rotate In -->
<div class="animate-rotate">Icône</div>
```

## ✨ Effets Hover

```html
<!-- Soulever + ombre -->
<div class="card hover-lift">Contenu</div>

<!-- Zoom 1.05 -->
<button class="btn hover-scale">Survol-moi</button>

<!-- Aura lumineuse -->
<span class="hover-glow">Texte avec aura</span>

<!-- Couleur primaire -->
<a class="hover-color" href="#">Lien coloré</a>

<!-- Fond semi-transparent -->
<div class="hover-bg p-3">Survolez-moi</div>
```

## 🎯 Boutons

```html
<!-- Primaire avec gradient -->
<button class="btn btn-primary">Cliquez</button>

<!-- Outline -->
<button class="btn btn-outline-primary">Outline</button>

<!-- Tailles -->
<button class="btn btn-sm">Petit</button>
<button class="btn btn-lg">Grand</button>

<!-- Avec icône -->
<button class="btn btn-primary">
    <i class="fas fa-download"></i> Télécharger
</button>
```

## 📊 Cartes

```html
<!-- Carte avec animation -->
<div class="card card-animated">
    <img src="image.jpg" class="card-img-top" alt="">
    <div class="card-body">
        <h4 class="card-title">Titre</h4>
        <p class="card-text">Description</p>
    </div>
    <div class="card-footer">
        <a href="#" class="btn btn-outline-primary">Détails</a>
    </div>
</div>

<!-- Grille responsive -->
<div class="card-grid">
    <div class="card">...</div>
    <div class="card">...</div>
    <div class="card">...</div>
</div>
```

## 🏷️ Badges

```html
<!-- Primaire -->
<span class="badge badge-custom">Nouveau</span>

<!-- Accent doré -->
<span class="badge badge-accent">Premium</span>

<!-- Avec pulsation -->
<span class="badge-custom badge-pulse">En direct</span>
```

## 🎨 Typographie

```html
<!-- Titre avec gradient -->
<h1 class="section-title">Notre Section</h1>

<!-- Sous-titre muted -->
<p class="section-subtitle">Description</p>

<!-- Texte muted -->
<p class="muted">Texte grisé</p>

<!-- Texte muted petit -->
<small class="muted-small">Infos secondaires</small>

<!-- Texte avec accent -->
<span class="text-accent">Important</span>

<!-- Gradient text -->
<span class="text-gradient">Texte dégradé</span>

<!-- Texte avec lueur -->
<span class="text-glow">Texte lumineux</span>
```

## 🔄 Loading & Spinners

```html
<!-- Spinner -->
<div class="spinner"></div>

<!-- Spinner petit -->
<div class="spinner spinner-small"></div>

<!-- Skeleton loading text -->
<div class="skeleton skeleton-text" style="width: 80%; height: 20px;"></div>

<!-- Skeleton avatar -->
<div class="skeleton skeleton-avatar"></div>

<!-- Pulse animation -->
<div class="animate-pulse">Contenu pulsant</div>
```

## 📈 Utilitaires d'espacement

```html
<!-- Margin bottom -->
<p class="mb-2">Petit margin</p>
<p class="mb-3">Moyen margin</p>
<p class="mb-4">Grand margin</p>
<p class="mb-5">Très grand margin</p>

<!-- Margin top -->
<div class="mt-3">Margin top</div>

<!-- Margin x/y -->
<div class="my-4">Margin vertical</div>

<!-- Padding -->
<div class="p-3">Padding 3</div>
<div class="px-4">Padding horizontal</div>
```

## 🎭 Stagger (décalage animations)

```html
<!-- Les enfants s'animent avec délai -->
<div class="stagger">
    <div class="card">Item 1</div>
    <div class="card">Item 2</div>
    <div class="card">Item 3</div>
</div>
```

## 📱 Responsive Utilities

```html
<!-- Cacher en mobile, afficher en medium+ -->
<div class="d-none d-md-block">
    Desktop only
</div>

<!-- Afficher en mobile, cacher en medium+ -->
<div class="d-md-none">
    Mobile only
</div>

<!-- Texte droit en medium+ -->
<p class="text-md-end">Aligné à droite en desktop</p>

<!-- Margin right en medium+ -->
<div class="me-md-3">Spacing</div>
```

## 🎯 Containers & Layout

```html
<!-- Container avec max-width 1200px -->
<div class="container">
    <div class="row">
        <div class="col-md-6">Moitié</div>
        <div class="col-md-6">Moitié</div>
    </div>
</div>

<!-- Section avec padding -->
<section class="py-5">
    <div class="container">
        <!-- Contenu -->
    </div>
</section>

<!-- Section avec background -->
<section class="py-5 bg-light">
    <div class="container">
        <!-- Contenu -->
    </div>
</section>
```

## 📋 Formulaires

```html
<!-- Input standard -->
<input type="text" class="form-control" placeholder="Votre nom">

<!-- Input focus (sera automatique) -->
<input type="email" class="form-control" placeholder="Email">

<!-- Select -->
<select class="form-select">
    <option>Choisissez...</option>
</select>

<!-- Label -->
<label class="form-label" for="input1">Mon label</label>
<input type="text" id="input1" class="form-control">
```

## 🚨 Alerts & Messages

```html
<!-- Alert primaire -->
<div class="alert alert-primary alert-animated">
    <i class="fas fa-info-circle"></i> Information
</div>

<!-- Alert success -->
<div class="alert alert-success">
    <i class="fas fa-check"></i> Succès !
</div>

<!-- Alert danger -->
<div class="alert alert-danger">
    <i class="fas fa-exclamation"></i> Erreur
</div>
```

## 🔗 Flexbox & Grid

```html
<!-- Flex avec space-between -->
<div class="d-flex justify-content-between align-items-center">
    <span>Gauche</span>
    <span>Droite</span>
</div>

<!-- Flex wrap -->
<div class="d-flex flex-wrap gap-3">
    <div class="btn">Item</div>
    <div class="btn">Item</div>
</div>

<!-- Gap (espacement) -->
<div class="gap-2">Petit espacement</div>
<div class="gap-3">Moyen espacement</div>
```

## 🎬 Parallax & Animations avancées

```html
<!-- Parallax effect (background-attachment: fixed) -->
<section class="parallax" style="background-image: url('bg.jpg');">
    <h1 class="text-white">Titre</h1>
</section>

<!-- Gradient animé -->
<div class="animate-gradient" style="
    background: linear-gradient(45deg, #0d6efd, #dba71c, #0d6efd);
    background-size: 200% 200%;
">
    Contenu avec gradient mouvant
</div>

<!-- Bounce animation -->
<div class="animate-bounce">
    <i class="fas fa-arrow-down"></i>
</div>
```

## 🎨 Couleurs personnalisées

```css
/* Modifier dans assets/css/style.css :root */
--primary: #0d6efd;        /* Bleu */
--accent: #dba71c;         /* Or */
--dark: #212529;           /* Noir */
--success: #198754;        /* Vert */
--danger: #dc3545;         /* Rouge */
--warning: #ffc107;        /* Jaune */
--info: #0dcaf0;           /* Cyan */
```

## 📋 Exemple complet : Card professionnelle

```html
<div class="card card-animated hover-lift delay-1">
    <img src="photo.jpg" class="card-img-top" alt="Photo">
    <div class="card-body">
        <h4 class="card-title">Titre du service</h4>
        <p class="card-text text-muted">Description courte du service</p>
        <div class="d-flex gap-2">
            <span class="badge badge-custom">Tag 1</span>
            <span class="badge badge-accent">Tag 2</span>
        </div>
    </div>
    <div class="card-footer">
        <button class="btn btn-primary hover-scale w-100">
            <i class="fas fa-arrow-right"></i> Détails
        </button>
    </div>
</div>
```

---

## 🚀 JavaScript Utilitaires

```javascript
// Valider un formulaire
if (AppComponents.validateForm('myForm')) {
    console.log('Formulaire valide !');
}

// Formater un nombre
const prix = AppComponents.formatNumber(1250.50);
// Résultat: "1 250,50" (français)

// Copier au presse-papiers
AppComponents.copyToClipboard("Texte à copier");

// Afficher une notification
AppComponents.showNotification('myElement', 'Message', 'success');
// Types: 'success', 'danger', 'warning', 'info'

// Debounce pour recherche
const search = AppComponents.debounce(function(query) {
    console.log('Cherchant:', query);
}, 300);
```

---

## ✅ Checklist de mise en œuvre

- [ ] Ajouter `.animate-slide-up` aux cartes
- [ ] Utiliser `.hover-lift` sur les boutons importants
- [ ] Ajouter `.card-animated` aux grilles
- [ ] Utiliser `.stagger` pour listes d'items
- [ ] Valider formulaires avec `validateForm()`
- [ ] Ajouter `.delay-1` à `.delay-5` pour échelonner
- [ ] Tester responsiveness avec `.d-none .d-md-block`
- [ ] Utiliser `.text-gradient` pour titres importants

---

**Version:** v1.0 | **Date:** février 2026 | **Bootstrap:** 5.3.0
