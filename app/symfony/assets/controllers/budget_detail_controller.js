import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal'];

    connect() {
        console.log('BudgetDetailController connected');
        // S'assurer que la modal est dans le bon état initial
        if (this.hasModalTarget) {
            this.modalTarget.style.display = 'none';
        }
    }

    async openModal(event) {
        console.log('openModal called', event);
        event.preventDefault();
        event.stopPropagation();

        const budgetId = event.currentTarget.dataset.budgetId;
        const url = event.currentTarget.dataset.budgetUrl;

        console.log('Budget ID:', budgetId);
        console.log('URL:', url);

        try {
            const response = await fetch(url);
            const html = await response.text();
            console.log('Response received');

            // Injecter le HTML dans la modal
            this.modalTarget.innerHTML = html;

            // Important: Attendre le prochain cycle de rendu
            requestAnimationFrame(() => {
                // Afficher la modal
                this.modalTarget.classList.add('budget__detail-modal--active');
                document.body.style.overflow = 'hidden';
                console.log('Modal activated');
            });
        } catch (error) {
            console.error('Erreur lors du chargement des détails:', error);
        }
    }

    close(event) {
        console.log('close called');
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        this.modalTarget.classList.remove('budget__detail-modal--active');
        document.body.style.overflow = '';

        // Nettoyer le contenu après la fermeture
        setTimeout(() => {
            this.modalTarget.innerHTML = '';
        }, 300); // Attendre la fin de l'animation
    }

    disconnect() {
        document.body.style.overflow = '';
    }
}
