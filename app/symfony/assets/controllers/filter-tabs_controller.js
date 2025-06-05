import { Controller } from '@hotwired/stimulus';

/**
 * Contrôleur Stimulus pour filtrer les cartes de réservation par statut
 * 
 * @author ManageChurch
 */
export default class extends Controller {
    connect() {
        // Initialiser l'état actif sur le filtre "all" par défaut
        this.filter('all');
    }

    filter(event) {
        // Récupérer le filtre sélectionné (soit depuis un événement, soit directement passé)
        const filterValue = typeof event === 'string' ? event : event.currentTarget.dataset.filter;

        // Mettre à jour l'état actif des boutons de filtre
        const filterButtons = this.element.querySelectorAll('.dashboard__filter-pill');
        filterButtons.forEach(button => {
            if (button.dataset.filter === filterValue) {
                button.classList.add('active');
            } else {
                button.classList.remove('active');
            }
        });

        const cards = document.querySelectorAll('.dashboard__event-card');

        // Filtrer les cartes en fonction du statut sélectionné
        cards.forEach(card => {
            const cardStatus = card.dataset.status;

            // Traiter "in_progress" comme "pending" pour la rétrocompatibilité
            const normalizedCardStatus = cardStatus === 'in_progress' ? 'pending' : cardStatus;
            const normalizedFilterValue = filterValue === 'in_progress' ? 'pending' : filterValue;

            if (normalizedFilterValue === 'all' || normalizedCardStatus === normalizedFilterValue) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });

        // Si aucune carte n'est visible après le filtrage, afficher un message
        let visibleCards = 0;
        cards.forEach(card => {
            if (card.style.display !== 'none') {
                visibleCards++;
            }
        });

        // Récupérer ou créer l'élément pour le message "aucun résultat"
        let noResultsMessage = document.querySelector('.dashboard__no-results');
        const eventCardsContainer = document.querySelector('.dashboard__event-cards');
        
        if (!noResultsMessage && eventCardsContainer) {
            noResultsMessage = document.createElement('div');
            noResultsMessage.className = 'dashboard__no-results';
            noResultsMessage.innerHTML = `
                <div class="dashboard__empty-state dashboard__empty-state--filter">
                    <div class="dashboard__empty-icon">
                        <i class="fas fa-filter"></i>
                    </div>
                    <div class="dashboard__empty-text">
                        <h5>Aucune réservation trouvée</h5>
                        <p>Aucune réservation ne correspond au filtre sélectionné.</p>
                    </div>
                </div>
            `;
            // Vérifier que eventCardsContainer existe avant d'utiliser .after()
            if (eventCardsContainer && typeof eventCardsContainer.after === 'function') {
                eventCardsContainer.after(noResultsMessage);
            }
        }

        // Afficher ou masquer le message en fonction des résultats
        if (noResultsMessage) {
            if (visibleCards === 0 && cards.length > 0) {
                noResultsMessage.style.display = 'block';
            } else {
                noResultsMessage.style.display = 'none';
            }
        }
    }
}
