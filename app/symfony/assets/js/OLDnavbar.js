/**
 * Navbar.js - Gestion des interactions de la barre de navigation flottante style etail.me
 * Fonctionnalités :
 * - Menu déroulant du profil utilisateur
 * - Animation du menu hamburger sur mobile
 * - Accessibilité clavier améliorée
 * - Effets de défilement
 */

document.addEventListener('DOMContentLoaded', function () {
    // Sélection des éléments
    const profileBtn = document.getElementById('profileDropdownBtn');
    const profileDropdown = document.getElementById('profileDropdownMenu');
    const navbar = document.querySelector('.navbar-float__profile');
    const mobileToggler = document.querySelector('.navbar-float__toggler');
    const mobileMenu = document.getElementById('mobileMenu');
    const navbarContainer = document.querySelector('.navbar-container');
    
    // Gestion du menu déroulant du profil
    if (profileBtn && profileDropdown && navbar) {
        // Ouverture/fermeture du menu au clic
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            navbar.classList.toggle('active');
        });

        // Fermeture du menu au clic en dehors
        document.addEventListener('click', function (e) {
            if (!navbar.contains(e.target)) {
                navbar.classList.remove('active');
            }
        });

        // Fermeture du menu avec la touche Echap
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && navbar.classList.contains('active')) {
                navbar.classList.remove('active');
                profileBtn.focus(); // Retour du focus au bouton pour une meilleure accessibilité
            }
        });

        // Gestion du focus trap pour l'accessibilité clavier
        const focusableElements = profileDropdown.querySelectorAll('a');
        if (focusableElements.length > 0) {
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];

            profileDropdown.addEventListener('keydown', function (e) {
                if (e.key === 'Tab') {
                    if (e.shiftKey && document.activeElement === firstFocusable) {
                        e.preventDefault();
                        lastFocusable.focus();
                    } else if (!e.shiftKey && document.activeElement === lastFocusable) {
                        e.preventDefault();
                        firstFocusable.focus();
                    }
                }
            });
        }
    }
    
    // Animation du menu hamburger sur mobile
    if (mobileToggler && mobileMenu) {
        mobileToggler.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            mobileMenu.classList.toggle('show');
            this.classList.toggle('active');
            
            console.log('Menu toggled:', mobileMenu.classList.contains('show'));
        });
        
        // Fermeture du menu au clic en dehors
        document.addEventListener('click', function(e) {
            if (mobileMenu.classList.contains('show') && 
                !mobileMenu.contains(e.target) && 
                !mobileToggler.contains(e.target)) {
                
                mobileMenu.classList.remove('show');
                mobileToggler.classList.remove('active');
            }
        });
    }
    
    // Effet de réduction de la navbar au défilement
    if (navbarContainer) {
        let lastScrollTop = 0;
        const scrollThreshold = 100; // Seuil de défilement pour déclencher l'effet
        
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Ajout d'une classe lorsque l'utilisateur défile vers le bas
            if (scrollTop > scrollThreshold) {
                navbarContainer.classList.add('navbar-scrolled');
            } else {
                navbarContainer.classList.remove('navbar-scrolled');
            }
            
            lastScrollTop = scrollTop;
        });
    }
    
    // Fermeture du menu mobile lors d'un clic sur un lien
    const mobileLinks = document.querySelectorAll('.navbar-float__mobile-link, .navbar-float__mobile-login, .navbar-float__mobile-cta, .navbar-float__mobile-logout');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (mobileMenu && mobileMenu.classList.contains('show')) {
                mobileMenu.classList.remove('show');
                if (mobileToggler) {
                    mobileToggler.classList.remove('active');
                }
            }
        });
    });
    
    // Ajout de l'effet de scroll pour la navbar flottante
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 50) {
            navbarContainer.classList.add('navbar-float--scrolled');
        } else {
            navbarContainer.classList.remove('navbar-float--scrolled');
        }
    });
});