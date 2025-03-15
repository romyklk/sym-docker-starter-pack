import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal']

    connect() {
        document.addEventListener('keydown', this.handleEscape.bind(this));
    }

    disconnect() {
        document.removeEventListener('keydown', this.handleEscape.bind(this));
    }

    openModal() {
        this.modalTarget.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    closeModal() {
        this.modalTarget.classList.remove('show');
        document.body.style.overflow = '';
    }

    handleEscape(event) {
        if (event.key === 'Escape') {
            this.closeModal();
        }
    }

    async submitForm(event) {
        event.preventDefault();
        const form = event.currentTarget;

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.ok) {
                this.closeModal();
                window.location.reload();
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }
}
