import { Controller } from '@hotwired/stimulus';
// Utiliser la variable globale confetti au lieu d'importer le module

/**
 * Home page controller
 * Manages the home page features including:
 * - Changing text animation in hero section
 * - Waitlist form submission
 * - Success animation with confetti effect
 */
export default class extends Controller {
    static targets = [
        'form',
        'emailInput',
        'submitButton',
        'messageContainer',
        'formContent',
        'successContent',
        'counter'
    ];

    connect() {
        console.log('Home controller connected');
        // L'animation du texte est gérée par text-rough.js
    }

    /**
     * Handle form submission
     * @param {Event} event - The form submit event
     */
    submitForm(event) {
        event.preventDefault();
        
        // Validation de base de l'email
        if (!this.emailInputTarget.value || !this.isValidEmail(this.emailInputTarget.value)) {
            this.showMessage('Veuillez entrer une adresse email valide.', 'error');
            return;
        }
        
        // Désactiver le bouton pendant la soumission
        this.submitButtonTarget.disabled = true;
        this.submitButtonTarget.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Envoi en cours...';
        
        // Envoyer directement les données du formulaire
        this.sendFormData();
    }

    /**
     * Send form data via AJAX
     */
    sendFormData() {
        try {
            // Utiliser directement le formulaire pour FormData
            const formData = new FormData(this.formTarget);
            
            // Débogage - Afficher les données envoyées
            console.log('Données du formulaire:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
            
            // Envoyer la requête AJAX sans en-tête Content-Type pour laisser le navigateur le définir automatiquement
            fetch('/api/waitlist', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erreur HTTP: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    this.handleSuccess();
                } else {
                    // Erreur avec message
                    this.showMessage((data && data.message) || 'Une erreur est survenue. Veuillez réessayer.', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur lors de la soumission du formulaire:', error);
                this.showMessage('Une erreur technique est survenue. Veuillez réessayer plus tard.', 'error');
            })
            .finally(() => {
                // Réactiver le bouton
                if (this.submitButtonTarget) {
                    this.submitButtonTarget.innerHTML = 'Réserver';
                    this.submitButtonTarget.disabled = false;
                }
            });
        } catch (error) {
            console.error('Erreur lors de la préparation de la requête:', error);
            this.showMessage('Une erreur technique est survenue. Veuillez réessayer plus tard.', 'error');
            
            // Réactiver le bouton
            if (this.submitButtonTarget) {
                this.submitButtonTarget.innerHTML = 'Réserver';
                this.submitButtonTarget.disabled = false;
            }
        }
    }

    /**
     * Handle successful form submission
     */
    handleSuccess() {
        try {
            if (this.hasFormContentTarget && this.hasSuccessContentTarget) {
                // Masquer le formulaire avec animation
                this.formContentTarget.classList.add('hidden');
                
                // Après un court délai, afficher l'animation de succès
                setTimeout(() => {
                    try {
                        this.successContentTarget.classList.add('show');
                        
                        // Lancer l'effet de confettis
                        this.triggerConfetti();
                    } catch (error) {
                        console.error('Erreur lors de l\'affichage du message de succès:', error);
                    }
                }, 500);
            } else {
                // Fallback si les éléments ne sont pas trouvés
                this.showMessage('Merci ! Votre place a été réservée avec succès.', 'success');
                if (this.hasEmailInputTarget) {
                    this.emailInputTarget.value = '';
                }
            }
        } catch (error) {
            console.error('Erreur lors du traitement du succès:', error);
        }
        
        // Mettre à jour le compteur
        if (this.hasCounterTarget) {
            const currentCount = parseInt(this.counterTarget.textContent, 10);
            if (!isNaN(currentCount) && currentCount > 0) {
                this.counterTarget.textContent = currentCount - 1;
            }
        }
    }

    /**
     * Display a message in the message container
     * @param {string} message - The message to display
     * @param {string} type - The type of message (success, error)
     */
    showMessage(message, type) {
        if (this.hasMessageContainerTarget) {
            this.messageContainerTarget.textContent = message;
            this.messageContainerTarget.className = 'waitlist-message';
            this.messageContainerTarget.classList.add(type);
            
            // Faire défiler jusqu'au message si nécessaire
            this.messageContainerTarget.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    /**
     * Validate email format
     * @param {string} email - The email to validate
     * @returns {boolean} - Whether the email is valid
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Trigger confetti animation
     */
    triggerConfetti() {
        try {
            // Configurer le canvas pour les confettis
            const canvasElement = document.getElementById('confettiCanvas');
            if (!canvasElement) return;
            
            // Vérifier que la fonction confetti est disponible
            if (typeof confetti !== 'function') {
                console.error('La fonction confetti n\'est pas disponible');
                return;
            }
            
            // Effet initial - Explosion centrale
            confetti({
                particleCount: 150,
                spread: 70,
                origin: { y: 0.6 },
                colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#ed64a6'],
                disableForReducedMotion: true
            });
        } catch (error) {
            console.error('Erreur lors du lancement des confettis:', error);
        }
        
        // Après un court délai, ajouter des canons latéraux
        setTimeout(() => {
            // Canon gauche
            confetti({
                particleCount: 80,
                angle: 60,
                spread: 55,
                origin: { x: 0, y: 0.65 },
                colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#ed64a6'],
                disableForReducedMotion: true
            });
            
            // Canon droit
            confetti({
                particleCount: 80,
                angle: 120,
                spread: 55,
                origin: { x: 1, y: 0.65 },
                colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#ed64a6'],
                disableForReducedMotion: true
            });
        }, 750);
        
        // Finale - Pluie de confettis
        setTimeout(() => {
            const duration = 3000;
            const end = Date.now() + duration;
            
            (function frame() {
                confetti({
                    particleCount: 2,
                    angle: 60,
                    spread: 55,
                    origin: { x: 0, y: 0.25 },
                    colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#ed64a6'],
                    disableForReducedMotion: true
                });
                
                confetti({
                    particleCount: 2,
                    angle: 120,
                    spread: 55,
                    origin: { x: 1, y: 0.25 },
                    colors: ['#9e6de0', '#4299e1', '#48bb78', '#ed8936', '#ed64a6'],
                    disableForReducedMotion: true
                });
                
                if (Date.now() < end) {
                    requestAnimationFrame(frame);
                }
            }());
        }, 1500);
    }

    /**
     * Clean up when controller is disconnected
     */
    disconnect() {
        // Nettoyage des ressources si nécessaire
    }
}
