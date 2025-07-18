import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["form", "cardElement", "cardErrors", "loadingSpinner", "submitButton", "submitText", "stripeLoading"]
    static values = {
        stripePublicKey: String,
        packagingId: String,
        validationUrl: String,
        locale: String
    }

    connect() {
        // Récupérer la locale depuis l'attribut HTML ou par défaut 'fr'
        this.localeValue = this.localeValue || document.documentElement.lang || 'fr'

        // Charger les traductions pour JavaScript
        this.loadTranslations()

        // Utiliser la méthode qui fonctionne : chargement direct
        this.initializeStripeDirectly()
    }

    loadTranslations() {
        // Récupérer les traductions depuis les attributs data du DOM
        this.translations = {
            payment_module_loading: this.element.dataset.paymentModuleLoading || "Le module de paiement n'est pas encore chargé. Veuillez patienter ou recharger la page.",
            payment_module_unavailable: this.element.dataset.paymentModuleUnavailable || "Module de paiement indisponible",
            payment_error_generic: this.element.dataset.paymentErrorGeneric || "Une erreur est survenue. Veuillez réessayer.",
            payment_error_declined: this.element.dataset.paymentErrorDeclined || "Votre carte a été refusée. Vérifiez les informations ou utilisez une autre carte.",
            payment_error_incorrect_number: this.element.dataset.paymentErrorIncorrectNumber || "Le numéro de carte est incorrect.",
            payment_error_incorrect_expiry: this.element.dataset.paymentErrorIncorrectExpiry || "La date d'expiration de votre carte est incorrecte.",
            payment_error_incorrect_cvc: this.element.dataset.paymentErrorIncorrectCvc || "Le code de sécurité de votre carte est incorrect.",
            payment_error_processing: this.element.dataset.paymentErrorProcessing || "Erreur lors de la validation du paiement",
            payment_error_connection: this.element.dataset.paymentErrorConnection || "Problème de connexion. Vérifiez votre connexion internet et réessayez.",
            stripe_load_error_title: this.element.dataset.stripeLoadErrorTitle || "Impossible de charger le module de paiement sécurisé",
            stripe_load_error_instructions: this.element.dataset.stripeLoadErrorInstructions || "Veuillez :",
            stripe_load_error_adblocker: this.element.dataset.stripeLoadErrorAdblocker || "• Désactiver votre bloqueur de publicités",
            stripe_load_error_scripts: this.element.dataset.stripeLoadErrorScripts || "• Autoriser les scripts Stripe",
            stripe_load_error_internet: this.element.dataset.stripeLoadErrorInternet || "• Vérifier votre connexion internet",
            stripe_load_error_reload: this.element.dataset.stripeLoadErrorReload || "Recharger la page"
        }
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
                this.setupStripe()
            }
            script.onerror = () => {
                console.error('Erreur')
                this.handleStripeLoadError()
            }
            document.head.appendChild(script)
        } else {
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
            this.stripe = window.Stripe(this.stripePublicKeyValue, {
                locale: this.localeValue // Configurer la locale pour Stripe
            })
            this.elements = this.stripe.elements({
                locale: this.localeValue // Aussi pour les éléments
            })
            this.setupCardElement()
            this.hideStripeLoading()
        } catch (error) {
            console.error('Erreur d\'initialisation Stripe')
            this.handleStripeLoadError()
        }
    }

    setupCardElement() {
        // Configuration avec styles et placeholder localisés
        const cardStyle = {
            base: {
                fontSize: '16px',
                fontFamily: 'system-ui, -apple-system, sans-serif',
                color: '#1f2937',
                '::placeholder': {
                    color: '#9ca3af'
                }
            },
            invalid: {
                color: '#ef4444',
                iconColor: '#ef4444'
            }
        }

        this.cardElement = this.elements.create('card', {
            style: cardStyle,
            hidePostalCode: true // Masquer le code postal si pas nécessaire
        })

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
                    <strong>${this.translations.stripe_load_error_title}</strong><br><br>
                    ${this.translations.stripe_load_error_instructions}<br>
                    ${this.translations.stripe_load_error_adblocker}<br>
                    ${this.translations.stripe_load_error_scripts}<br>
                    ${this.translations.stripe_load_error_internet}<br><br>
                    <button onclick="location.reload()" style="margin-top: 10px; padding: 8px 16px; background: #6366f1; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        ${this.translations.stripe_load_error_reload}
                    </button>
                </div>
            `
        }

        if (this.hasSubmitButtonTarget) {
            this.submitButtonTarget.disabled = true
            this.submitButtonTarget.style.opacity = '0.5'
        }
        if (this.hasSubmitTextTarget) {
            this.submitTextTarget.textContent = this.translations.payment_module_unavailable
        }
    }

    async submit(event) {
        event.preventDefault()

        if (!this.stripe || !this.cardElement) {
            this.showError(this.translations.payment_module_loading)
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
                window.location.href = result.redirectUrl
            } else if (result.error === 'email_exists' && result.action === 'reload_page') {
                // Recharger la page pour afficher le message flash
                window.location.reload()
            } else {
                throw new Error(result.error || this.translations.payment_error_processing)
            }

        } catch (error) {
            console.error('Erreur processSubscription:', error)
            throw new Error(this.translations.payment_error_connection)
        }
    }

    handlePaymentError(error) {
        console.error('Erreur de paiement:', error)

        let errorMessage = error.message || this.translations.payment_error_generic

        // Messages d'erreur spécifiques traduits
        if (errorMessage.includes('Your card was declined')) {
            errorMessage = this.translations.payment_error_declined
        } else if (errorMessage.includes('Your card number is incorrect')) {
            errorMessage = this.translations.payment_error_incorrect_number
        } else if (errorMessage.includes('Your card\'s expiration date is incorrect')) {
            errorMessage = this.translations.payment_error_incorrect_expiry
        } else if (errorMessage.includes('Your card\'s security code is incorrect')) {
            errorMessage = this.translations.payment_error_incorrect_cvc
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
