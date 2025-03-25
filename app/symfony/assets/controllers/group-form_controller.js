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
        
        this.clearErrors();

        try {
            const formData = new FormData(this.formTarget);
            const response = await fetch(this.formTarget.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.ok || response.status === 422) {
                const result = await response.json();

                if (result.success) {
                    this.closeModal();
                    window.location.reload();
                } else if (result.errors) {
                    this.displayErrors(result.errors);
                }
            } else {
                console.error('Erreur HTTP:', response.status);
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

    clearErrors() {
        const errorElements = this.formTarget.querySelectorAll('.invalid-feedback');
        errorElements.forEach(element => element.remove());
        
        const formControls = this.formTarget.querySelectorAll('.form-control');
        formControls.forEach(control => control.classList.remove('is-invalid'));
    }

    displayErrors(errors) {
        for (const [fieldName, errorMessage] of Object.entries(errors)) {
            const inputField = this.formTarget.querySelector(`[name="group_member[${fieldName}]"]`);
            
            if (inputField) {
                inputField.classList.add('is-invalid');
                
                const errorElement = document.createElement('div');
                errorElement.classList.add('invalid-feedback');
                errorElement.textContent = errorMessage;
                
                inputField.parentNode.insertBefore(errorElement, inputField.nextSibling);
            }
        }
    }
}