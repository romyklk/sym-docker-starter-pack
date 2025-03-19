import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal'];

    connect() {
    }

    async openModal(event) {
        event.preventDefault();
        event.stopPropagation();

        const budgetId = event.currentTarget.dataset.budgetId;
        const url = event.currentTarget.dataset.budgetUrl;
        const budgetName = event.currentTarget.closest('.budget-card').querySelector('.category-name').textContent.trim();

        try {
            const response = await fetch(url);
            if (!response.ok) throw new Error('Network response was not ok');

            const html = await response.text();

            const detailModal = document.getElementById('budgetDetailModalContent');
            if (detailModal) {
                detailModal.innerHTML = html;

                const modalTitle = document.getElementById('budgetDetailModalLabel');
                if (modalTitle) {
                    modalTitle.textContent = `Détails du budget: ${budgetName}`;
                }

                const bsModal = new bootstrap.Modal(document.getElementById('budgetDetailModal'));
                bsModal.show();
            } else {
                console.error('Element budgetDetailModalContent not found');
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }

    disconnect() {
    }
}
