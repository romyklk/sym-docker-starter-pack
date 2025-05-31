import { Controller } from '@hotwired/stimulus';

/**
 * Navbar Controller - Gestion des interactions de la barre de navigation flottante style etail.me
 * Fonctionnalités :
 * - Menu déroulant du profil utilisateur
 * - Animation du menu hamburger sur mobile
 * - Accessibilité clavier améliorée
 * - Effets de défilement
 */
export default class extends Controller {
    static targets = [
        'profileButton',
        'profileDropdown',
        'profileContainer',
        'mobileToggler',
        'mobileMenu',
        'navbarContainer'
    ];

    connect() {
        // Stocker les références aux fonctions liées pour pouvoir les supprimer plus tard
        this.boundHandleOutsideClick = this.handleOutsideClick.bind(this);
        this.boundHandleEscapeKey = this.handleEscapeKey.bind(this);
        this.boundHandleScroll = this.handleScroll.bind(this);
        
        // Initialiser les écouteurs d'événements pour les clics en dehors des menus
        document.addEventListener('click', this.boundHandleOutsideClick);
        document.addEventListener('keydown', this.boundHandleEscapeKey);
        
        // Initialiser l'écouteur pour le défilement
        window.addEventListener('scroll', this.boundHandleScroll);
        
        // Initialiser les écouteurs pour les liens du menu mobile
        if (this.hasMobileMenuTarget) {
            const mobileLinks = this.mobileMenuTarget.querySelectorAll('.navbar-float__mobile-link, .navbar-float__mobile-login, .navbar-float__mobile-cta, .navbar-float__mobile-logout');
            this.boundCloseMobileMenu = this.closeMobileMenu.bind(this);
            mobileLinks.forEach(link => {
                link.addEventListener('click', this.boundCloseMobileMenu);
            });
        }
        
        // Initialiser le focus trap pour l'accessibilité
        if (this.hasProfileDropdownTarget) {
            this.initFocusTrap();
        }
        
        // Initialiser l'état des menus
        if (this.hasMobileTogglerTarget) {
            this.mobileTogglerTarget.setAttribute('aria-expanded', 'false');
        }
    }

    disconnect() {
        // Nettoyer les écouteurs d'événements lors de la déconnexion du contrôleur
        document.removeEventListener('click', this.boundHandleOutsideClick);
        document.removeEventListener('keydown', this.boundHandleEscapeKey);
        window.removeEventListener('scroll', this.boundHandleScroll);
        
        // Nettoyer les écouteurs du menu mobile
        if (this.hasMobileMenuTarget && this.boundCloseMobileMenu) {
            const mobileLinks = this.mobileMenuTarget.querySelectorAll('.navbar-float__mobile-link, .navbar-float__mobile-login, .navbar-float__mobile-cta, .navbar-float__mobile-logout');
            mobileLinks.forEach(link => {
                link.removeEventListener('click', this.boundCloseMobileMenu);
            });
        }
    }
    
    // Gestion du menu déroulant du profil
    toggleProfileDropdown(event) {
        event.preventDefault();
        event.stopPropagation();
        
        if (this.hasProfileContainerTarget && this.hasProfileDropdownTarget) {
            this.profileContainerTarget.classList.toggle('active');
            this.profileDropdownTarget.classList.toggle('show');
        }
    }
    
    // Gestion du menu mobile
    toggleMobileMenu(event) {
        event.preventDefault();
        event.stopPropagation();
        
        if (this.hasMobileMenuTarget && this.hasMobileTogglerTarget) {
            const isExpanded = this.mobileMenuTarget.classList.contains('show');
            this.mobileMenuTarget.classList.toggle('show');
            this.mobileTogglerTarget.classList.toggle('active');
            
            // Mettre à jour l'attribut aria-expanded pour l'accessibilité
            this.mobileTogglerTarget.setAttribute('aria-expanded', !isExpanded);
        }
    }
    
    // Fermeture du menu mobile
    closeMobileMenu() {
        if (this.hasMobileMenuTarget && this.hasMobileTogglerTarget) {
            this.mobileMenuTarget.classList.remove('show');
            this.mobileTogglerTarget.classList.remove('active');
            // Mettre à jour l'attribut aria-expanded
            this.mobileTogglerTarget.setAttribute('aria-expanded', 'false');
        }
    }
    
    // Gestion des clics en dehors des menus
    handleOutsideClick(event) {
        // Fermeture du menu profil si clic en dehors
        if (this.hasProfileContainerTarget && this.hasProfileButtonTarget && this.hasProfileDropdownTarget) {
            if ((this.profileContainerTarget.classList.contains('active') || 
                 this.profileDropdownTarget.classList.contains('show')) && 
                !this.profileContainerTarget.contains(event.target) && 
                !this.profileButtonTarget.contains(event.target)) {
                this.profileContainerTarget.classList.remove('active');
                this.profileDropdownTarget.classList.remove('show');
            }
        }
        
        // Fermeture du menu mobile si clic en dehors
        if (this.hasMobileMenuTarget && this.hasMobileTogglerTarget) {
            if (this.mobileMenuTarget.classList.contains('show') && 
                !this.mobileMenuTarget.contains(event.target) && 
                !this.mobileTogglerTarget.contains(event.target)) {
                this.closeMobileMenu();
            }
        }
    }
    
    // Gestion de la touche Echap
    handleEscapeKey(event) {
        if (event.key === 'Escape') {
            // Fermeture du menu profil
            if (this.hasProfileContainerTarget && this.hasProfileButtonTarget && this.hasProfileDropdownTarget) {
                if (this.profileContainerTarget.classList.contains('active') || 
                    this.profileDropdownTarget.classList.contains('show')) {
                    this.profileContainerTarget.classList.remove('active');
                    this.profileDropdownTarget.classList.remove('show');
                    this.profileButtonTarget.focus(); // Retour du focus au bouton
                }
            }
            
            // Fermeture du menu mobile
            if (this.hasMobileMenuTarget) {
                if (this.mobileMenuTarget.classList.contains('show')) {
                    this.closeMobileMenu();
                }
            }
        }
    }
    
    // Gestion du défilement
    handleScroll() {
        if (this.hasNavbarContainerTarget) {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Ajout d'une classe lorsque l'utilisateur défile vers le bas
            if (scrollTop > 50) {
                this.navbarContainerTarget.classList.add('navbar-float--scrolled');
            } else {
                this.navbarContainerTarget.classList.remove('navbar-float--scrolled');
            }
        }
    }
    
    // Initialisation du focus trap pour l'accessibilité
    initFocusTrap() {
        const focusableElements = this.profileDropdownTarget.querySelectorAll('a');
        if (focusableElements.length > 0) {
            const firstFocusable = focusableElements[0];
            const lastFocusable = focusableElements[focusableElements.length - 1];
            
            this.profileDropdownTarget.addEventListener('keydown', (event) => {
                if (event.key === 'Tab') {
                    if (event.shiftKey && document.activeElement === firstFocusable) {
                        event.preventDefault();
                        lastFocusable.focus();
                    } else if (!event.shiftKey && document.activeElement === lastFocusable) {
                        event.preventDefault();
                        firstFocusable.focus();
                    }
                }
            });
        }
    }
}
