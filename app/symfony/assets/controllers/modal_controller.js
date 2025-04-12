import { Controller } from '@hotwired/stimulus';

/**
 * Contrôleur pour gérer les modales d'alerte avec l'API Popover HTML
 * et un polyfill pour les navigateurs non compatibles
 */
export default class extends Controller {
    static targets = ['modal', 'overlay', 'closeButton'];
    static values = {
        type: String
    }

    connect() {
        // Vérifier immédiatement si le navigateur supporte l'API Popover
        this.supportsPopover = HTMLElement.prototype.hasOwnProperty('popover');
        console.log(`Modal controller connected (API Popover supportée: ${this.supportsPopover})`);

        // Mettre à jour le badge de support immédiatement lors de la connexion du contrôleur
        this.updateSupportBadge();

        // Initialiser les modales
        this.initPopover();
    }

    disconnect() {
        // Nettoyer les événements si nécessaire
        if (this.hasModalTarget && !this.supportsPopover) {
            document.removeEventListener('keydown', this.handleEscKey);
            if (this.hasOverlayTarget) {
                this.overlayTarget.removeEventListener('click', this.handleOverlayClick);
            }
        }
    }

    initPopover() {
        if (!this.hasModalTarget) return;

        if (!this.supportsPopover) {
            // Appliquer le polyfill
            this.initPolyfill();
        } else {
            // Configurer l'API Popover native
            this.modalTarget.setAttribute('popover', 'auto');
        }

        // Ajouter les écouteurs d'événements pour la fermeture
        if (this.hasCloseButtonTarget) {
            this.closeButtonTargets.forEach(button => {
                button.addEventListener('click', () => this.close());
            });
        }

        // Écouteur global pour la touche Echap
        this.handleEscKey = (e) => {
            if (e.key === 'Escape') this.close();
        };
        document.addEventListener('keydown', this.handleEscKey);
    }

    initPolyfill() {
        // Créer un overlay si nécessaire
        if (!this.hasOverlayTarget) {
            const overlay = document.createElement('div');
            overlay.classList.add('component__alert-modal-overlay');
            overlay.setAttribute('data-modal-target', 'overlay');
            document.body.appendChild(overlay);

            // Réassocier la cible après création
            this.overlayTarget = overlay;
        }

        // Gérer le clic sur l'overlay pour fermer
        this.handleOverlayClick = () => this.close();
        this.overlayTarget.addEventListener('click', this.handleOverlayClick);

        // Cacher l'overlay et la modale initialement
        this.overlayTarget.hidden = true;
        this.modalTarget.hidden = true;
    }

    open() {
        if (!this.hasModalTarget) return;

        if (this.supportsPopover) {
            this.modalTarget.showPopover();
        } else {
            // Polyfill
            document.body.style.overflow = 'hidden';
            this.overlayTarget.hidden = false;
            this.modalTarget.hidden = false;
        }
    }

    close() {
        if (!this.hasModalTarget) return;

        if (this.supportsPopover) {
            this.modalTarget.hidePopover();
        } else {
            // Animation de fermeture
            this.modalTarget.classList.add('closing');
            this.overlayTarget.classList.add('closing');

            // Attendre la fin de l'animation avant de cacher
            setTimeout(() => {
                this.modalTarget.hidden = true;
                this.overlayTarget.hidden = true;
                document.body.style.overflow = ''; // Restaurer le scroll
                this.modalTarget.classList.remove('closing');
                this.overlayTarget.classList.remove('closing');
            }, 300);
        }
    }

    // Méthodes d'ouverture spécifiques par type
    openWarning(event) {
        if (event) event.preventDefault();
        this.open();
    }

    openSuccess(event) {
        if (event) event.preventDefault();
        this.open();
    }

    openPrimary(event) {
        if (event) event.preventDefault();
        this.open();
    }

    // Méthode spécifique pour mettre à jour le badge de support uniquement pour la demo
    // et non pour la production
    // Cette méthode est appelée pour mettre à jour le badge de support
    // en fonction de la prise en charge de l'API Popover
    // et du polyfill activé
    // pour les navigateurs non compatibles
    // et pour les navigateurs compatibles
    // avec l'API Popover
    updateSupportBadge() {
        const supportElement = document.getElementById('popover-support');
        if (supportElement) {
            // Mise à jour immédiate du badge en fonction du support de Popover
            if (this.supportsPopover) {
                supportElement.className = 'ml-3 badge badge-pill badge-success';
                supportElement.textContent = 'Supporté';
            } else {
                supportElement.className = 'ml-3 badge badge-pill badge-warning';
                supportElement.textContent = 'Polyfill activé';
            }
        }
    }
}
