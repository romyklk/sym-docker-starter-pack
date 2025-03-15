import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal', 'form']
    static values = {
        url: String
    }

    editGroupe() {
        this.modalTarget.classList.add('show');
    }

    closeModal() {
        this.modalTarget.classList.remove('show');
    }

    async submitForm(event) {
        event.preventDefault();
        const formData = new FormData(this.formTarget);

        try {
            const response = await fetch(this.urlValue, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    window.location.reload();
                }
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }
}
