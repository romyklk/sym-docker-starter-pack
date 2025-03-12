import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal']

    openModal() {
        this.modalTarget.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    closeModal() {
        this.modalTarget.classList.remove('show');
        document.body.style.overflow = '';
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
                window.location.reload(); // Les messages flash seront affichés après le rechargement
            }
        } catch (error) {
            console.error('Erreur:', error);
            window.location.reload(); // En cas d'erreur, on recharge aussi pour afficher les messages flash
        }
    }
}
