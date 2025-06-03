import { Controller } from '@hotwired/stimulus';

/**
 * Demo request form controller
 */
export default class extends Controller {
    static targets = ['form', 'phone', 'button', 'message'];
    static values = {
        url: String
    };

    connect() {
        // Log connection for debugging
        console.log('Demo request controller connected');
    }

    submit(event) {
        event.preventDefault();

        const phone = this.phoneTarget.value.trim();
        
        // Validation basique
        if (!phone) {
            this.showMessage(this.phoneTarget.dataset.emptyError, 'error');
            return;
        }

        // Validation du format du téléphone
        const phoneRegex = /^[0-9\s\-\+\.]{10,15}$/;
        if (!phoneRegex.test(phone)) {
            this.showMessage(this.phoneTarget.dataset.invalidError, 'error');
            return;
        }

        // Désactiver le bouton pendant la soumission
        this.buttonTarget.disabled = true;
        const originalButtonText = this.buttonTarget.textContent;
        this.buttonTarget.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi...';

        // Utiliser une approche plus simple pour la soumission du formulaire
        const formData = new FormData(this.formTarget);
        
        // Utiliser XMLHttpRequest au lieu de fetch pour une meilleure compatibilité
        const xhr = new XMLHttpRequest();
        xhr.open('POST', this.urlValue, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        xhr.onload = () => {
            this.buttonTarget.disabled = false;
            this.buttonTarget.textContent = originalButtonText;
            
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        this.showMessage(data.message, 'success');
                        this.phoneTarget.value = '';
                    } else {
                        this.showMessage(data.message, 'error');
                    }
                } catch (e) {
                    console.error('Erreur lors du parsing de la réponse:', e);
                    this.showMessage('Une erreur s\'est produite lors du traitement de la réponse.', 'error');
                }
            } else {
                this.showMessage('Une erreur s\'est produite. Veuillez réessayer.', 'error');
            }
        };
        
        xhr.onerror = () => {
            console.error('Erreur réseau lors de la requête');
            this.buttonTarget.disabled = false;
            this.buttonTarget.textContent = originalButtonText;
            this.showMessage('Une erreur réseau s\'est produite. Veuillez réessayer.', 'error');
        };
        
        xhr.send(formData);
    }

    showMessage(message, type) {
        this.messageTarget.textContent = message;
        this.messageTarget.className = 'footer-demo-message mt-2';
        this.messageTarget.classList.add(type === 'error' ? 'text-danger' : 'text-success');
        this.messageTarget.style.display = 'block';
        
        // Masquer le message après 5 secondes si c'est un succès
        if (type === 'success') {
            setTimeout(() => {
                this.messageTarget.style.display = 'none';
            }, 5000);
        }
    }
}
