import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["toggleButton", "filtersSection", "toggleIcon", "toggleText", "form", "resetButton", "filterElement"]

    connect() {
        // Vérifier s'il y a des filtres actifs
        const urlParams = new URLSearchParams(window.location.search)
        const activeParams = ['status', 'sort_name', 'sort_created', 'sort_balance', 'search']
        const hasActiveFilters = activeParams.some(param => urlParams.get(param))

        // État initial - filtres visibles par défaut
        this.toggleButtonTarget.classList.add('active')
        this.filtersSectionTarget.classList.add('show')

        // Si pas de filtres actifs, on peut les masquer au démarrage
        if (!hasActiveFilters) {
            // Optionnel: garder visible ou masquer
            // this.hideFilters()
        }

        // Configurer les événements auto-submit et has-value pour les éléments de filtre
        this.filterElementTargets.forEach(element => {
            // Marquer les éléments avec valeur
            if (element.value) {
                element.classList.add('has-value')
            }

            // Auto-submit sur changement
            element.addEventListener('change', (event) => {
                this.handleFilterChange(event)
            })

            // Pour les inputs texte, aussi écouter l'événement input
            if (element.type === 'text') {
                element.addEventListener('input', (event) => {
                    this.handleInputChange(event)
                })
            }
        })
    }

    toggle() {
        if (this.filtersSectionTarget.style.display === 'none' || this.filtersSectionTarget.style.display === '') {
            this.showFilters()
        } else {
            this.hideFilters()
        }
    }

    showFilters() {
        this.filtersSectionTarget.style.display = 'block'
        this.toggleIconTarget.classList.remove('fa-chevron-down')
        this.toggleIconTarget.classList.add('fa-chevron-up')
        this.toggleTextTarget.textContent = 'Masquer les filtres'
        this.toggleButtonTarget.classList.add('active')

        // Animation d'apparition
        setTimeout(() => {
            this.filtersSectionTarget.classList.add('show')
        }, 10)
    }

    hideFilters() {
        this.filtersSectionTarget.classList.remove('show')
        setTimeout(() => {
            this.filtersSectionTarget.style.display = 'none'
            this.toggleIconTarget.classList.remove('fa-chevron-up')
            this.toggleIconTarget.classList.add('fa-chevron-down')
            this.toggleTextTarget.textContent = 'Afficher les filtres'
            this.toggleButtonTarget.classList.remove('active')
        }, 300)
    }

    handleFilterChange(event) {
        const element = event.target

        // Gérer la classe has-value
        if (element.value) {
            element.classList.add('has-value')
        } else {
            element.classList.remove('has-value')
        }

        // Délai pour permettre la saisie complète dans les inputs
        if (element.type === 'text') {
            clearTimeout(element.searchTimeout)
            element.searchTimeout = setTimeout(() => {
                this.formTarget.submit()
            }, 500)
        } else {
            this.formTarget.submit()
        }
    }

    handleInputChange(event) {
        const element = event.target

        // Gérer la classe has-value pour les inputs
        if (element.value) {
            element.classList.add('has-value')
        } else {
            element.classList.remove('has-value')
        }
    }

    reset() {
        const url = new URL(window.location)
        url.search = ''
        window.location.href = url.toString()
    }
}
