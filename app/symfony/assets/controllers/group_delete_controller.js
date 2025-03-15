import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["modal"];
    static values = {
        deleteUrl: String
    };

    connect() {
        console.log("URL de suppression:", this.deleteUrlValue); // Pour débugger
    }

    openModal(event) {
        event.preventDefault();
        this.modalTarget.style.display = 'block';
        this.modalTarget.classList.add('show');
        document.body.classList.add('modal-open');
    }

    closeModal(event) {
        event.preventDefault();
        this.modalTarget.style.display = 'none';
        this.modalTarget.classList.remove('show');
        document.body.classList.remove('modal-open');
    }

    async deleteGroup(event) {
        event.preventDefault();

        if (!this.deleteUrlValue) {
            console.error('URL de suppression non définie');
            return;
        }

        try {
            console.log("Tentative de suppression à l'URL:", this.deleteUrlValue); // Pour débugger
            const response = await fetch(this.deleteUrlValue, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            if (data.success) {
                this.closeModal(event);
                window.location.href = '/middle/group-member/list';
            }
        } catch (error) {
            console.error('Erreur lors de la suppression:', error);
        }
    }
}
