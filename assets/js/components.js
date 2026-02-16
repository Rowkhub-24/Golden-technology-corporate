/* Components.js - Composants JavaScript réutilisables et améliorations interactives */

document.addEventListener('DOMContentLoaded', function() {
    initializeAllComponents();
});

/**
 * Initialiser tous les composants
 */
function initializeAllComponents() {
    smoothScroll();
    enhancedButtons();
    cardHoverEffects();
    navbarActiveLink();
    lazyLoadImages();
    newsletterForm();
    sidebarToggle();
    responsiveTables();
    animateOnScroll();
}

/**
 * Smooth scroll pour les liens d'ancrage
 */
function smoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                document.querySelector(href).scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Amélioration des boutons (ripple effect)
 */
function enhancedButtons() {
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
}

/**
 * Effets de hover avances sur les cartes
 */
function cardHoverEffects() {
    // Removed: Animation reset was causing content to disappear on hover.
    // Hover effects are now CSS-based only (see animations.css and style.css)
    // CSS :hover rules handle all card interactions.
}

/**
 * Marquer le lien actif dans la navbar
 */
function navbarActiveLink() {
    const navLinks = document.querySelectorAll('.navbar .nav-link');
    const currentLocation = location.pathname;
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (currentLocation.includes(href) && href !== '/') {
            link.classList.add('active');
        } else if (currentLocation === '/' && href === '<?php echo SITE_URL; ?>') {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

/**
 * Lazy loading d'images (intersection observer)
 */
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback pour navigateurs sans support
        images.forEach(img => {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
        });
    }
}

/**
 * Gestion du formulaire newsletter
 */
function newsletterForm() {
    const form = document.getElementById('newsletterForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = this.querySelector('input[type="email"]').value;
        const response = document.getElementById('newsletterResponse');
        
        // Validation simple
        if (!email || !email.includes('@')) {
            showNotification('response', 'Veuillez entrer une adresse email valide', 'danger');
            return;
        }
        
        // Simuler l'envoi (remplacer par AJAX si backend disponible)
        showNotification('response', 'Merci ! Vous êtes abonné à notre newsletter.', 'success');
        this.reset();
    });
}

/**
 * Toggle sidebar mobile
 */
function sidebarToggle() {
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.querySelector('.sidebar, .admin-sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
        
        // Fermer au clic sur un lien
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                sidebar.classList.remove('show');
            });
        });
    }
}

/**
 * Tables responsives améliorées
 */
function responsiveTables() {
    const tables = document.querySelectorAll('.table');
    
    tables.forEach(table => {
        // Ajouter des labels aux cellules pour mobile
        const rows = table.querySelectorAll('tbody tr');
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent);
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (headers[index]) {
                    cell.setAttribute('data-label', headers[index]);
                }
            });
        });
    });
}

/**
 * Animation au défilement (Intersection Observer)
 */
function animateOnScroll() {
    const elements = document.querySelectorAll('[data-animate]');
    
    if ('IntersectionObserver' in window) {
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    scrollObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });
        
        elements.forEach(el => scrollObserver.observe(el));
    } else {
        elements.forEach(el => el.classList.add('animated'));
    }
}

/**
 * Afficher des notifications
 */
function showNotification(elementId, message, type = 'success') {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const alertClass = `alert alert-${type}`;
    element.innerHTML = `<div class="${alertClass}" role="alert">${message}</div>`;
    
    setTimeout(() => {
        element.innerHTML = '';
    }, 5000);
}

/**
 * Validation de formulaires
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

/**
 * Formater les nombres (prix, statistiques)
 */
function formatNumber(num, decimals = 2) {
    return parseFloat(num).toLocaleString('fr-FR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}

/**
 * Copier au presse-papiers
 */
function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('clipboard-response', 'Copié au presse-papiers !', 'success');
        });
    } else {
        // Fallback pour navigateurs plus anciens
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
    }
}

/**
 * Débounce pour recherche et filtrage
 */
function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), delay);
    };
}

/**
 * Exporter les fonctions
 */
window.AppComponents = {
    smoothScroll,
    enhancedButtons,
    cardHoverEffects,
    lazyLoadImages,
    newsletterForm,
    sidebarToggle,
    responsiveTables,
    animateOnScroll,
    showNotification,
    validateForm,
    formatNumber,
    copyToClipboard,
    debounce
};
