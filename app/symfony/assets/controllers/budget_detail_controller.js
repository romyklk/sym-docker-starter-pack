import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal'];

    connect() {
        console.log('BudgetDetailController connected');
    }

    async openModal(event) {
        event.preventDefault();
        event.stopPropagation();

        const budgetId = event.currentTarget.dataset.budgetId;
        const url = event.currentTarget.dataset.budgetUrl;
        // Récupérer le nom du budget depuis les attributs de data ou du DOM
        const budgetName = event.currentTarget.closest('.budget-card').querySelector('.category-name').textContent.trim();

        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error('Network response was not ok');

            const html = await response.text();

            // Vérifier si l'élément existe
            const detailModal = document.getElementById('budgetDetailModalContent');
            if (detailModal) {
                detailModal.innerHTML = html;

                // Mettre à jour le titre de la modal avec le nom du budget
                const modalTitle = document.getElementById('budgetDetailModalLabel');
                if (modalTitle) {
                    modalTitle.textContent = `Détails du budget: ${budgetName}`;
                }

                // Utiliser Bootstrap 5 syntax
                const bsModal = new bootstrap.Modal(document.getElementById('budgetDetailModal'));
                bsModal.show();
            } else {
                console.error('Element budgetDetailModalContent not found');
                alert('Impossible d\'afficher les détails du budget. Veuillez réessayer.');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors du chargement des détails.');
        }
    }

    disconnect() {
        // Clean up
    }
}
