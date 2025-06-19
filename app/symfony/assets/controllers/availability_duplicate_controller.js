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
        "currentMonth"
    ]

    connect() {
        console.log("Availability duplicate controller connected!")
        this.selectedDates = []
        this.currentDate = new Date()
        this.currentDate.setDate(1) // Premier jour du mois

        this.initializeEventListeners()
        this.generateCalendar()
        this.updateSelectionMode()
        this.updateTimeFields()
    }

    initializeEventListeners() {
        console.log("Initializing event listeners...")

        // Gestion du mode de sélection
        const selectionModeInputs = this.element.querySelectorAll('input[name="duplicate_availability[selectionMode]"]')
        console.log("Found selection mode inputs:", selectionModeInputs.length)
        selectionModeInputs.forEach(radio => {
            radio.addEventListener('change', () => {
                console.log("Selection mode changed:", radio.value)
                this.updateSelectionMode()
            })
        })

        // Gestion des horaires
        const keepOriginalTimesInput = this.element.querySelector('input[name="duplicate_availability[keepOriginalTimes]"]')
        console.log("Found keep original times input:", !!keepOriginalTimesInput)
        if (keepOriginalTimesInput) {
            keepOriginalTimesInput.addEventListener('change', () => {
                console.log("Keep original times changed:", keepOriginalTimesInput.checked)
                this.updateTimeFields()
            })
        }
    }

    updateSelectionMode() {
        const selectedMode = this.element.querySelector('input[name="duplicate_availability[selectionMode]"]:checked')?.value
        console.log("Current selection mode:", selectedMode)

        const manualSection = this.element.querySelector('.availability__duplicate-section--manual')
        const recurrenceSection = this.element.querySelector('.availability__duplicate-section--recurrence')

        if (selectedMode === 'manual') {
            if (manualSection) manualSection.classList.remove('hidden')
            if (recurrenceSection) recurrenceSection.classList.remove('active')
        } else {
            if (manualSection) manualSection.classList.add('hidden')
            if (recurrenceSection) recurrenceSection.classList.add('active')
        }
    }

    updateTimeFields() {
        const keepOriginalTimesInput = this.element.querySelector('input[name="duplicate_availability[keepOriginalTimes]"]')
        const timeFields = this.element.querySelector('.availability__duplicate-time-fields')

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
            header.className = 'availability__duplicate-calendar-header'
            header.textContent = day
            this.calendarGridTarget.appendChild(header)
        })

        // Calculer le premier jour du mois et le nombre de jours
        const firstDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1)
        const startDate = new Date(firstDay)
        startDate.setDate(startDate.getDate() - (firstDay.getDay() === 0 ? 6 : firstDay.getDay() - 1))

        // Générer 42 jours (6 semaines)
        for (let i = 0; i < 42; i++) {
            // FIX: Créer la date correctement pour éviter les problèmes de fuseau horaire
            const cellDate = new Date(startDate.getFullYear(), startDate.getMonth(), startDate.getDate() + i)

            const cell = document.createElement('div')
            cell.className = 'availability__duplicate-calendar-day'
            cell.textContent = cellDate.getDate()

            const today = new Date()
            today.setHours(0, 0, 0, 0) // Réinitialiser les heures pour comparaison

            // LIMITE: 6 mois maximum à partir d'AUJOURD'HUI (pas du mois courant)
            const maxDate = new Date()
            maxDate.setMonth(today.getMonth() + 6)
            maxDate.setDate(today.getDate()) // Même jour que aujourd'hui, 6 mois plus tard
            maxDate.setHours(23, 59, 59, 999) // Fin de journée pour comparaison

            // Normaliser cellDate pour comparaison
            const normalizedCellDate = new Date(cellDate.getFullYear(), cellDate.getMonth(), cellDate.getDate())

            // Vérifier les conditions
            const isCurrentMonth = cellDate.getMonth() === this.currentDate.getMonth()
            const isPast = normalizedCellDate < today
            const isTooFar = normalizedCellDate > maxDate
            const isSelected = this.selectedDates.includes(this.formatDateToString(cellDate))

            if (!isCurrentMonth) {
                cell.classList.add('availability__duplicate-calendar-day--other-month')
            }

            if (isPast || isTooFar) {
                cell.classList.add('availability__duplicate-calendar-day--disabled')
            } else {
                cell.addEventListener('click', () => {
                    const dateString = this.formatDateToString(cellDate)
                    console.log("Date clicked:", dateString)
                    this.toggleDate(dateString)
                })
                cell.style.cursor = 'pointer'
            }

            if (isSelected) {
                cell.classList.add('availability__duplicate-calendar-day--selected')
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
                    return `<span class="availability__duplicate-selected-tag">
                        ${formattedDate}
                        <span class="availability__duplicate-selected-tag-remove" data-action="click->availability-duplicate#removeDate" data-availability-duplicate-date-param="${date}">×</span>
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
        const selectedMode = this.element.querySelector('input[name="duplicate_availability[selectionMode]"]:checked')?.value

        if (selectedMode === 'manual') {
            if (this.selectedDates.length === 0) {
                event.preventDefault()

                // Afficher une alerte plus élégante
                const alertDiv = document.createElement('div')
                alertDiv.className = 'alert alert-danger mt-3'
                alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Veuillez sélectionner au moins une date.'

                // Insérer l'alerte au début du formulaire
                const form = this.element
                form.insertBefore(alertDiv, form.firstChild)

                // Supprimer l'alerte après 5 secondes
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv)
                    }
                }, 5000)

                return false
            }

            // Mettre à jour l'input avec les dates sélectionnées
            this.updateSelectedDatesInput()
        }

        return true
    }

    /**
     * Formate une date en string YYYY-MM-DD sans problème de fuseau horaire
     */
    formatDateToString(date) {
        const year = date.getFullYear()
        const month = String(date.getMonth() + 1).padStart(2, '0')
        const day = String(date.getDate()).padStart(2, '0')
        return `${year}-${month}-${day}`
    }
}
