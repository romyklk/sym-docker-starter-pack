import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    static targets = [
        "manualSection",
        "recurrenceSection",
        "timeFields",
        "newStartTime",
        "newEndTime",
        "selectedDatesInput",
        "selectedDatesContainer",
        "calendarGrid",
        "currentMonth",
        "modeOption",
        "selectionModeRadio",
        "alertsContainer",
        "photosPreview",
        "duplicatePhotosCheckbox"
    ]

    connect() {
        console.log("Worship duplicate controller connected!")
        this.selectedDates = []
        this.currentDate = new Date()
        this.currentDate.setDate(1) // Premier jour du mois

        this.initializeEventListeners()
        this.generateCalendar()
        this.updateSelectionMode()
        this.updateTimeFields()
        this.initializeModeOptions()
        this.scrollToAlertsIfNeeded()
    }

    initializeEventListeners() {
        console.log("Initializing event listeners...")

        // Gestion du mode de sélection
        const selectionModeInputs = this.element.querySelectorAll('input[name="duplicate_worship[selectionMode]"]')
        console.log("Found selection mode inputs:", selectionModeInputs.length)
        selectionModeInputs.forEach(radio => {
            radio.addEventListener('change', () => {
                console.log("Selection mode changed:", radio.value)
                this.updateSelectionMode()
            })
        })

        // Gestion des horaires
        const keepOriginalTimesInput = this.element.querySelector('input[name="duplicate_worship[keepOriginalTimes]"]')
        console.log("Found keep original times input:", !!keepOriginalTimesInput)
        if (keepOriginalTimesInput) {
            keepOriginalTimesInput.addEventListener('change', () => {
                console.log("Keep original times changed:", keepOriginalTimesInput.checked)
                this.updateTimeFields()
            })
        }

        // Gestion de la checkbox photos
        const duplicatePhotosInput = this.element.querySelector('input[name="duplicate_worship[duplicatePhotos]"]')
        if (duplicatePhotosInput) {
            duplicatePhotosInput.addEventListener('change', () => {
                this.togglePhotosPreview()
            })
        }
    }

    updateSelectionMode() {
        const selectedMode = this.element.querySelector('input[name="duplicate_worship[selectionMode]"]:checked')?.value
        console.log("Current selection mode:", selectedMode)

        const manualSection = this.element.querySelector('.worship__duplicate-section--manual')
        const recurrenceSection = this.element.querySelector('.worship__duplicate-section--recurrence')

        if (selectedMode === 'manual') {
            if (manualSection) manualSection.classList.remove('hidden')
            if (recurrenceSection) recurrenceSection.classList.remove('active')
        } else {
            if (manualSection) manualSection.classList.add('hidden')
            if (recurrenceSection) recurrenceSection.classList.add('active')
        }
    }

    updateTimeFields() {
        const keepOriginalTimesInput = this.element.querySelector('input[name="duplicate_worship[keepOriginalTimes]"]')
        const timeFields = this.element.querySelector('.worship__duplicate-time-fields')

        if (keepOriginalTimesInput && keepOriginalTimesInput.checked) {
            if (timeFields) timeFields.classList.remove('active')
            if (this.hasNewStartTimeTarget) this.newStartTimeTarget.disabled = true
            if (this.hasNewEndTimeTarget) this.newEndTimeTarget.disabled = true
        } else {
            if (timeFields) timeFields.classList.add('active')
            if (this.hasNewStartTimeTarget) this.newStartTimeTarget.disabled = false
            if (this.hasNewEndTimeTarget) this.newEndTimeTarget.disabled = false
        }
    }

    generateCalendar() {
        console.log("Generating calendar...")
        if (!this.hasCalendarGridTarget) {
            console.error("Calendar grid target not found!")
            return
        }

        // Effacer le calendrier existant
        this.calendarGridTarget.innerHTML = ''

        // Afficher le mois/année actuel
        const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
            'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']
        if (this.hasCurrentMonthTarget) {
            this.currentMonthTarget.textContent = monthNames[this.currentDate.getMonth()] + ' ' + this.currentDate.getFullYear()
        }

        // En-têtes des jours
        const dayHeaders = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']
        dayHeaders.forEach(day => {
            const header = document.createElement('div')
            header.className = 'worship__duplicate-calendar-header'
            header.textContent = day
            this.calendarGridTarget.appendChild(header)
        })

        // Calculer le premier jour du mois et le nombre de jours
        const firstDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1)
        const startDate = new Date(firstDay)
        startDate.setDate(startDate.getDate() - (firstDay.getDay() === 0 ? 6 : firstDay.getDay() - 1))

        // Générer 42 jours (6 semaines)
        for (let i = 0; i < 42; i++) {
            const cellDate = new Date(startDate)
            cellDate.setDate(startDate.getDate() + i)

            const cell = document.createElement('div')
            cell.className = 'worship__duplicate-calendar-day'
            cell.textContent = cellDate.getDate()

            const today = new Date()
            const maxDate = new Date()
            maxDate.setMonth(maxDate.getMonth() + 6)

            // Vérifier les conditions
            const isCurrentMonth = cellDate.getMonth() === this.currentDate.getMonth()
            const isPast = cellDate < today
            const isTooFar = cellDate > maxDate
            const isSelected = this.selectedDates.includes(cellDate.toISOString().split('T')[0])

            if (!isCurrentMonth) {
                cell.classList.add('worship__duplicate-calendar-day--other-month')
            }

            if (isPast || isTooFar) {
                cell.classList.add('worship__duplicate-calendar-day--disabled')
            } else {
                cell.addEventListener('click', () => {
                    console.log("Date clicked:", cellDate.toISOString().split('T')[0])
                    this.toggleDate(cellDate.toISOString().split('T')[0])
                })
                cell.style.cursor = 'pointer'
            }

            if (isSelected) {
                cell.classList.add('worship__duplicate-calendar-day--selected')
            }

            this.calendarGridTarget.appendChild(cell)
        }

        console.log("Calendar generated with", this.calendarGridTarget.children.length, "cells")
    }

    toggleDate(dateString) {
        console.log("Toggling date:", dateString)
        const index = this.selectedDates.indexOf(dateString)
        if (index > -1) {
            this.selectedDates.splice(index, 1)
            console.log("Date removed")
        } else {
            this.selectedDates.push(dateString)
            console.log("Date added")
        }

        console.log("Selected dates:", this.selectedDates)
        this.updateSelectedDatesDisplay()
        this.updateSelectedDatesInput()
        this.generateCalendar() // Regenerate to update selected state
    }

    removeDate(event) {
        const dateString = event.params.date
        console.log("Removing date:", dateString)
        const index = this.selectedDates.indexOf(dateString)
        if (index > -1) {
            this.selectedDates.splice(index, 1)
            this.updateSelectedDatesDisplay()
            this.updateSelectedDatesInput()
            this.generateCalendar()
        }
    }

    updateSelectedDatesDisplay() {
        if (!this.hasSelectedDatesContainerTarget) {
            console.error("Selected dates container target not found!")
            return
        }

        if (this.selectedDates.length === 0) {
            this.selectedDatesContainerTarget.innerHTML = '<em class="text-muted">Aucune date sélectionnée</em>'
        } else {
            this.selectedDatesContainerTarget.innerHTML = this.selectedDates
                .sort()
                .map(date => {
                    const formattedDate = new Date(date).toLocaleDateString('fr-FR')
                    return `<span class="worship__duplicate-selected-tag">
                        ${formattedDate}
                        <span class="worship__duplicate-selected-tag-remove" data-action="click->worship-duplicate#removeDate" data-worship-duplicate-date-param="${date}">×</span>
                    </span>`
                })
                .join('')
        }
    }

    updateSelectedDatesInput() {
        if (this.hasSelectedDatesInputTarget) {
            this.selectedDatesInputTarget.value = JSON.stringify(this.selectedDates)
            console.log("Updated input value:", this.selectedDatesInputTarget.value)
        } else {
            console.error("Selected dates input target not found!")
        }
    }

    prevMonth() {
        console.log("Previous month clicked")
        this.currentDate.setMonth(this.currentDate.getMonth() - 1)
        this.generateCalendar()
    }

    nextMonth() {
        console.log("Next month clicked")
        const maxDate = new Date()
        maxDate.setMonth(maxDate.getMonth() + 6)

        if (this.currentDate < maxDate) {
            this.currentDate.setMonth(this.currentDate.getMonth() + 1)
            this.generateCalendar()
        }
    }

    submitForm(event) {
        console.log("Form submitted")
        // Validation côté client avant soumission
        const selectedMode = this.element.querySelector('input[name="duplicate_worship[selectionMode]"]:checked')?.value

        if (selectedMode === 'manual') {
            if (this.selectedDates.length === 0) {
                event.preventDefault()

                // Afficher une alerte plus élégante
                const alertDiv = document.createElement('div')
                alertDiv.className = 'alert alert-danger mt-3'
                alertDiv.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span>Vous devez sélectionner au moins une date pour dupliquer le worship.</span>
                    </div>
                `

                // Supprimer les anciennes alertes
                const existingAlerts = this.element.querySelectorAll('.alert')
                existingAlerts.forEach(alert => alert.remove())

                // Ajouter la nouvelle alerte
                if (this.hasAlertsContainerTarget) {
                    this.alertsContainerTarget.appendChild(alertDiv)
                } else {
                    // Fallback si pas de container d'alertes
                    const formContent = this.element.querySelector('.worship__duplicate-form-content')
                    if (formContent) {
                        formContent.insertBefore(alertDiv, formContent.firstChild)
                    }
                }

                // Scroller vers l'alerte
                alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' })

                return false
            }
        }

        // Réinitialiser les alertes si validation réussie
        const existingAlerts = this.element.querySelectorAll('.alert')
        existingAlerts.forEach(alert => alert.remove())
    }

    initializeModeOptions() {
        console.log("Initializing mode options...")

        // Gestion des modes de sélection visuels
        const modeOptions = this.element.querySelectorAll('.worship__duplicate-mode-option')
        const radioInputs = this.element.querySelectorAll('input[name="duplicate_worship[selectionMode]"]')

        // Initialiser l'état visuel
        radioInputs.forEach((radio, index) => {
            if (radio.checked) {
                modeOptions[index].classList.add('worship__duplicate-mode-option--active')
            }

            radio.addEventListener('change', () => {
                // Retirer la classe active de toutes les options
                modeOptions.forEach(option => option.classList.remove('worship__duplicate-mode-option--active'))

                // Ajouter la classe active à l'option sélectionnée
                if (radio.checked) {
                    modeOptions[index].classList.add('worship__duplicate-mode-option--active')
                }
            })
        })

        // Permettre le clic sur toute la card pour sélectionner
        modeOptions.forEach((option, index) => {
            option.addEventListener('click', () => {
                radioInputs[index].checked = true
                radioInputs[index].dispatchEvent(new Event('change'))
            })
        })
    }

    scrollToAlertsIfNeeded() {
        // Faire défiler vers les messages d'alerte s'ils existent
        const alertsContainer = this.element.querySelector('.worship__duplicate-alerts')
        if (alertsContainer) {
            setTimeout(() => {
                alertsContainer.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start',
                    inline: 'nearest'
                })
            }, 300)
        }
    }

    togglePhotosPreview() {
        const duplicatePhotosInput = this.element.querySelector('input[name="duplicate_worship[duplicatePhotos]"]')
        const photosPreview = this.element.querySelector('.worship__duplicate-photos-preview')

        if (duplicatePhotosInput && photosPreview) {
            if (duplicatePhotosInput.checked) {
                photosPreview.classList.add('visible')
                photosPreview.classList.remove('hidden')
            } else {
                photosPreview.classList.add('hidden')
                photosPreview.classList.remove('visible')
            }
        }
    }
}
