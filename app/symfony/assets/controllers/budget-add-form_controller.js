import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['modal', 'form']
    static values = {
        url: String
    }

    connect() {
        // Initialiser l'état de la modal
        this.modalTarget.style.display = 'none';
    }

    openModal(event) {
        event.preventDefault();
        this.modalTarget.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        this.modalTarget.classList.add('is-active');
    }

    closeModal() {
        this.modalTarget.style.display = 'none';
        document.body.style.overflow = 'auto';
        this.modalTarget.classList.remove('is-active');
    }

    closeOnBackdrop(event) {
        if (event.target === this.modalTarget) {
            this.closeModal();
        }
    }

    async onSubmit(event) {
        event.preventDefault();
        const form = this.formTarget;
        const formData = new FormData(form);

        try {
            const response = await fetch(this.urlValue, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            switch (data.status) {
                case 'success':
                    this.closeModal();
                    window.location.reload();
                    break;

                case 'validation_error':
                    this.clearErrors();
                    if (data.errors) {
                        this.displayErrors(data.errors);
                    }
                    break;

                case 'error':
                    break;
            }
        } catch (error) {
            console.warn('Erreur réseau:', error);
        }
    }

    displayErrors(errors) {
        const form = this.formTarget;
        Object.entries(errors).forEach(([field, message]) => {
            const input = form.querySelector(`[name="budget[${field}]"]`);
            if (input) {
                input.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = message;
                input.parentNode.appendChild(errorDiv);
            }
        });
    }

    clearErrors() {
        const form = this.formTarget;
        form.querySelectorAll('.is-invalid').forEach(input => {
            input.classList.remove('is-invalid');
        });
        form.querySelectorAll('.error-message').forEach(div => {
            div.remove();
        });
    }
}
