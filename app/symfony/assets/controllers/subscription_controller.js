import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["form", "cardElement", "cardErrors", "loadingSpinner", "submitButton", "submitText", "stripeLoading"]
    static values = {
        stripePublicKey: String,
        packagingId: String,
        validationUrl: String
    }

    connect() {
        // Utiliser la méthode qui fonctionne : chargement direct
        this.initializeStripeDirectly()
    }

    initializeStripeDirectly() {
        // Si Stripe est déjà chargé, l'utiliser directement
        if (window.Stripe) {
            this.setupStripe()
            return
        }

        // Sinon, charger le script et attendre qu'il soit prêt
        if (!document.querySelector('script[src="https://js.stripe.com/v3/"]')) {
            const script = document.createElement('script')
            script.src = 'https://js.stripe.com/v3/'
            script.onload = () => {
                console.log('Stripe.js chargé avec succès')
                this.setupStripe()
            }
            script.onerror = () => {
                console.error('Erreur de chargement de Stripe.js')
                this.handleStripeLoadError()
            }
            document.head.appendChild(script)
        } else {
            // Le script existe déjà, attendre qu'il soit prêt
            this.waitForStripe()
        }
    }

    waitForStripe() {
        let attempts = 0
        const checkStripe = () => {
            if (window.Stripe) {
                this.setupStripe()
            } else if (attempts < 50) {
                attempts++
                setTimeout(checkStripe, 100)
            } else {
                this.handleStripeLoadError()
            }
        }
        checkStripe()
    }

    setupStripe() {
        try {
            this.stripe = window.Stripe(this.stripePublicKeyValue)
            this.elements = this.stripe.elements()
            this.setupCardElement()
            this.hideStripeLoading()
            console.log('Stripe initialisé avec succès')
        } catch (error) {
            console.error('Erreur d\'initialisation Stripe:', error)
            this.handleStripeLoadError()
        }
    }

    setupCardElement() {
        // Style simple comme dans votre script qui fonctionne
        this.cardElement = this.elements.create('card')
        this.cardElement.mount('#card-element')
        this.cardElement.on('change', this.handleCardChange.bind(this))
    }

    handleCardChange(event) {
        if (event.error) {
            this.cardErrorsTarget.textContent = event.error.message
        } else {
            this.cardErrorsTarget.textContent = ''
        }
    }

    showStripeLoading() {
        if (this.hasStripeLoadingTarget) {
            this.stripeLoadingTarget.classList.add('show')
        }
        if (this.hasCardElementTarget) {
            this.cardElementTarget.style.display = 'none'
        }
    }

    hideStripeLoading() {
        if (this.hasStripeLoadingTarget) {
            this.stripeLoadingTarget.style.display = 'none'
        }
        if (this.hasCardElementTarget) {
            this.cardElementTarget.style.display = 'block'
        }
    }

    handleStripeLoadError() {
        console.error('Erreur de chargement de Stripe.js')
        this.hideStripeLoading()

        if (this.hasCardElementTarget) {
            this.cardElementTarget.innerHTML = `
                <div style="padding: 20px; text-align: center; color: #ef4444; border: 2px dashed #ef4444; border-radius: 8px;">
                    <i class="fas fa-exclamation-triangle"></i><br><br>
                    <strong>Impossible de charger le module de paiement sécurisé</strong><br><br>
                    Veuillez :<br>
                    • Désactiver votre bloqueur de publicités<br>
                    • Autoriser les scripts Stripe<br>
                    • Vérifier votre connexion internet<br><br>
                    <button onclick="location.reload()" style="margin-top: 10px; padding: 8px 16px; background: #6366f1; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Recharger la page
                    </button>
                </div>
            `
        }

        if (this.hasSubmitButtonTarget) {
            this.submitButtonTarget.disabled = true
            this.submitButtonTarget.style.opacity = '0.5'
        }
        if (this.hasSubmitTextTarget) {
            this.submitTextTarget.textContent = 'Module de paiement indisponible'
        }
    }

    async submit(event) {
        event.preventDefault()

        if (!this.stripe || !this.cardElement) {
            this.showError('Le module de paiement n\'est pas encore chargé. Veuillez patienter ou recharger la page.')
            return
        }

        this.showLoading()
        this.disableSubmitButton()

        // Récupérer les données du formulaire
        const formData = new FormData(this.formTarget)
        const firstname = formData.get('firstname')
        const lastname = formData.get('lastname')
        const email = formData.get('email')
        const organisation = formData.get('organisation')

        try {
            // Créer directement un Payment Method (plus simple et fiable)
            const { paymentMethod, error } = await this.stripe.createPaymentMethod({
                type: 'card',
                card: this.cardElement,
                billing_details: {
                    name: `${firstname} ${lastname}`,
                    email: email,
                    address: {
                        country: 'FR',
                    },
                },
            })

            if (error) {
                throw new Error(error.message)
            }

            console.log('Payment Method créé:', paymentMethod.id)

            // Envoyer directement au backend avec le Payment Method
            await this.processSubscription(paymentMethod, {
                firstname,
                lastname,
                email,
                organisation
            })

        } catch (error) {
            this.handlePaymentError(error)
        }
    }

    async processSubscription(paymentMethod, userInfo) {
        try {
            const response = await fetch(this.validationUrlValue, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    paymentMethodId: paymentMethod.id,
                    packagingId: this.packagingIdValue,
                    ...userInfo
                })
            })

            const result = await response.json()

            if (result.success && result.redirectUrl) {
                // Utiliser l'URL de redirection retournée par l'API
                window.location.href = result.redirectUrl
            } else {
                throw new Error(result.error || 'Erreur lors de la validation du paiement')
            }

        } catch (error) {
            console.error('Erreur processSubscription:', error)
            throw new Error('Problème de connexion. Vérifiez votre connexion internet et réessayez.')
        }
    }

    handlePaymentError(error) {
        console.error('Erreur de paiement:', error)

        let errorMessage = error.message || 'Une erreur est survenue. Veuillez réessayer.'

        // Messages d'erreur spécifiques
        if (errorMessage.includes('Your card was declined')) {
            errorMessage = 'Votre carte a été refusée. Vérifiez les informations ou utilisez une autre carte.'
        } else if (errorMessage.includes('Your card number is incorrect')) {
            errorMessage = 'Le numéro de carte est incorrect.'
        } else if (errorMessage.includes('Your card\'s expiration date is incorrect')) {
            errorMessage = 'La date d\'expiration de votre carte est incorrecte.'
        } else if (errorMessage.includes('Your card\'s security code is incorrect')) {
            errorMessage = 'Le code de sécurité de votre carte est incorrect.'
        }

        this.showError(errorMessage)
        this.hideLoading()
        this.enableSubmitButton()
    }

    showError(message) {
        if (this.hasCardErrorsTarget) {
            this.cardErrorsTarget.textContent = message
        }
    }

    showLoading() {
        if (this.hasLoadingSpinnerTarget) {
            this.loadingSpinnerTarget.style.display = 'block'
        }
    }

    hideLoading() {
        if (this.hasLoadingSpinnerTarget) {
            this.loadingSpinnerTarget.style.display = 'none'
        }
    }

    disableSubmitButton() {
        if (this.hasSubmitButtonTarget) {
            this.submitButtonTarget.disabled = true
        }
    }

    enableSubmitButton() {
        if (this.hasSubmitButtonTarget) {
            this.submitButtonTarget.disabled = false
        }
    }

    clearErrors() {
        if (this.hasCardErrorsTarget) {
            this.cardErrorsTarget.textContent = ''
            this.cardErrorsTarget.style.display = 'none'
        }
    }
}
