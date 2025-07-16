import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = ["toggleButton", "filtersSection", "toggleIcon", "toggleText", "form", "resetButton", "filterElement"]

    connect() {
        const urlParams = new URLSearchParams(window.location.search)
        const activeParams = ['status', 'sort_name', 'sort_created', 'sort_balance', 'search']
        const hasActiveFilters = activeParams.some(param => urlParams.get(param))

        this.toggleButtonTarget.classList.add('active')
        this.filtersSectionTarget.classList.add('show')

        if (!hasActiveFilters) {
            // Optionnel: garder visible ou masquer
            // this.hideFilters()
        }

        // Configurer les événements auto-submit et has-value pour les éléments de filtre
        this.filterElementTargets.forEach(element => {
            if (element.value) {
                element.classList.add('has-value')
            }

            element.addEventListener('change', (event) => {
                this.handleFilterChange(event)
            })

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

        if (element.type === 'text') {
            clearTimeout(element.searchTimeout)
            element.searchTimeout = setTimeout(() => {
                this.submitWithDelay()
            }, 500)
        } else {
            this.submitWithDelay()
        }
    }

    submitWithDelay() {
        if (this.submitTimeout) {
            clearTimeout(this.submitTimeout)
        }

        this.showLoadingState()

        this.submitTimeout = setTimeout(() => {
            this.formTarget.submit()
        }, 150) 
    }

    showLoadingState() {
        const container = this.element
        container.classList.add('loading')

        this.filterElementTargets.forEach(element => {
            element.style.opacity = '0.8'
        })
    }

    hideLoadingState() {
        const container = this.element
        container.classList.remove('loading')

        this.filterElementTargets.forEach(element => {
            element.style.opacity = '1'
        })
    }

    handleInputChange(event) {
        const element = event.target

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
