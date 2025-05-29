import { Controller } from '@hotwired/stimulus';

/**
 * Pricing page controller
 *
 * @author Cascade
 */
export default class extends Controller {
    static targets = [
        'billingToggle',
        'priceAmount',
        'pricePeriod',
        'toggleLabel',
        'faqItem',
        'featureNavItem',
        'featureDetail',
        'scrollIndicator',
        'featureSection',
        'animateElement'
    ];

    connect() {
        // Exécuter l'animation au défilement une fois au chargement
        this.animateOnScroll();
        
        // Exécuter l'animation des fonctionnalités une fois au chargement
        this.animateFeatures();
        
        // Ajouter les écouteurs d'événements pour le défilement
        window.addEventListener('scroll', this.animateOnScroll.bind(this));
        window.addEventListener('scroll', this.animateFeatures.bind(this));
    }

    disconnect() {
        // Supprimer les écouteurs d'événements lors de la déconnexion du contrôleur
        window.removeEventListener('scroll', this.animateOnScroll.bind(this));
        window.removeEventListener('scroll', this.animateFeatures.bind(this));
    }

    // Toggle entre facturation mensuelle et annuelle
    toggleBilling() {
        const isYearly = this.billingToggleTarget.checked;
        
        // Toggle des labels
        this.toggleLabelTargets.forEach(label => {
            label.classList.toggle('active');
        });
        
        // Mise à jour des prix
        this.priceAmountTargets.forEach(element => {
            const monthlyPrice = element.getAttribute('data-monthly');
            const yearlyPrice = element.getAttribute('data-yearly');
            element.textContent = isYearly ? yearlyPrice : monthlyPrice;
        });
        
        // Mise à jour des périodes
        this.pricePeriodTargets.forEach(element => {
            element.textContent = isYearly ? '/an' : '/mois';
        });
    }

    // Accordéon FAQ
    toggleFaq(event) {
        const item = event.currentTarget.closest('.pricing-faq__item');
        const isActive = item.classList.contains('active');
        
        // Fermer tous les items actifs
        this.faqItemTargets.forEach(faqItem => {
            faqItem.classList.remove('active');
            const faqIcon = faqItem.querySelector('.pricing-faq__icon i');
            faqIcon.classList.remove('fa-minus');
            faqIcon.classList.add('fa-plus');
        });
        
        // Ouvrir l'item cliqué s'il n'était pas déjà actif
        if (!isActive) {
            item.classList.add('active');
            const faqIcon = item.querySelector('.pricing-faq__icon i');
            faqIcon.classList.remove('fa-plus');
            faqIcon.classList.add('fa-minus');
        }
    }

    // Animation au défilement
    animateOnScroll() {
        this.animateElementTargets.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementPosition < windowHeight * 0.85) {
                element.classList.add('animated');
            }
        });
    }

    // Smooth scroll pour le bouton de défilement
    scrollToPlans() {
        const plansSection = document.querySelector('.pricing-plans');
        if (plansSection) {
            plansSection.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Navigation interactive des fonctionnalités
    switchFeature(event) {
        const featureId = event.currentTarget.getAttribute('data-feature');
        
        // Désactiver tous les items de navigation
        this.featureNavItemTargets.forEach(item => {
            item.classList.remove('active');
        });
        
        // Désactiver tous les détails
        this.featureDetailTargets.forEach(detail => {
            detail.classList.remove('active');
        });
        
        // Activer l'item de navigation cliqué
        event.currentTarget.classList.add('active');
        
        // Activer le détail correspondant
        const targetDetail = document.getElementById(featureId);
        if (targetDetail) {
            targetDetail.classList.add('active');
        }
    }

    // Animation d'entrée pour les fonctionnalités
    animateFeatures() {
        if (!this.featureSectionTarget) return;
        
        const featureSectionPosition = this.featureSectionTarget.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        
        if (featureSectionPosition < windowHeight * 0.75) {
            this.featureSectionTarget.classList.add('animated');
            
            // Animation séquentielle des items de la sidebar
            this.featureNavItemTargets.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('animated');
                }, 100 * index);
            });
            
            // Animation du contenu actif
            const activeDetail = document.querySelector('.pricing-features__detail.active');
            if (activeDetail) {
                setTimeout(() => {
                    activeDetail.classList.add('animated');
                }, 300);
            }
            
            // Ne déclencher l'animation qu'une seule fois
            window.removeEventListener('scroll', this.animateFeatures.bind(this));
        }
    }
}
