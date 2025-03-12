import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal', 'form', 'preview']

    connect() {
        this.addEventListeners();
    }

    addEventListeners() {
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') this.closeModal();
        });

        this.modalTarget.addEventListener('click', e => {
            if (e.target === this.modalTarget) this.closeModal();
        });
    }

    openModal(event) {
        event.preventDefault();
        document.body.style.overflow = 'hidden';
        this.modalTarget.classList.add('show');
    }

    closeModal() {
        document.body.style.overflow = '';
        this.modalTarget.classList.remove('show');
        if (this.hasFormTarget) {
            this.formTarget.reset();
        }
    }

    async submitForm(event) {
        event.preventDefault();

        try {
            const formData = new FormData(this.formTarget);
            const response = await fetch(this.formTarget.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.success) {
                this.closeModal();
                window.location.reload();
            }
        } catch (error) {
            console.error('Erreur:', error);
        }
    }

    previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewTarget.innerHTML = `<img src="${e.target.result}" alt="Aperçu">`;
                this.previewTarget.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
}