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

        // Debug: Ajouter un listener pour la soumission du formulaire
        this.element.addEventListener('submit', (e) => {
            console.log("Formulaire en cours de soumission...", e)
            console.log("Données du formulaire:", new FormData(this.element))
        })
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

        // Gestion des photos
        if (this.hasDuplicatePhotosCheckboxTarget) {
            this.duplicatePhotosCheckboxTarget.addEventListener('change', () => {
                this.updatePhotosPreview()
            })
        }

        // Gestion des nouveaux horaires
        const timeInputs = this.element.querySelectorAll('input[name*="newStartTime"], input[name*="newEndTime"]')
        timeInputs.forEach(input => {
            input.addEventListener('change', () => {
                this.updateTimeFields()
            })
        })
    }

    updateSelectionMode() {
        console.log("Updating selection mode...")
        const selectedMode = this.element.querySelector('input[name="duplicate_worship[selectionMode]"]:checked')?.value
        console.log("Selected mode:", selectedMode)

        if (this.hasManualSectionTarget) {
            this.manualSectionTarget.style.display = selectedMode === 'manual' ? 'block' : 'none'
        }

        if (this.hasRecurrenceSectionTarget) {
            this.recurrenceSectionTarget.style.display = selectedMode === 'recurrence' ? 'block' : 'none'
        }
    }

    updateTimeFields() {
        console.log("Updating time fields...")
        const useNewTime = this.element.querySelector('input[name="duplicate_worship[useNewTime]"]')?.checked || false
        console.log("Use new time:", useNewTime)

        if (this.hasTimeFieldsTarget) {
            this.timeFieldsTarget.style.display = useNewTime ? 'block' : 'none'
        }

        if (useNewTime) {
            if (this.hasNewStartTimeTarget) this.newStartTimeTarget.disabled = false
            if (this.hasNewEndTimeTarget) this.newEndTimeTarget.disabled = false
        } else {
            if (this.hasNewStartTimeTarget) this.newStartTimeTarget.disabled = true
            if (this.hasNewEndTimeTarget) this.newEndTimeTarget.disabled = true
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
            // Ensure we're working with local date components
            cellDate.setHours(12, 0, 0, 0) // Set to noon to avoid timezone issues

            const cell = document.createElement('div')
            cell.className = 'worship__duplicate-calendar-day'
            cell.textContent = cellDate.getDate()

            const today = new Date()
            today.setHours(0, 0, 0, 0) // Set to start of day for accurate comparison
            const maxDate = new Date()
            maxDate.setMonth(maxDate.getMonth() + 6)
            maxDate.setHours(23, 59, 59, 999) // Set to end of day

            // Vérifier les conditions
            const isCurrentMonth = cellDate.getMonth() === this.currentDate.getMonth()
            const isPast = cellDate < today
            const isTooFar = cellDate > maxDate
            // Fix timezone issue: use local date components instead of ISO string
            const dateString = cellDate.getFullYear() + '-' +
                String(cellDate.getMonth() + 1).padStart(2, '0') + '-' +
                String(cellDate.getDate()).padStart(2, '0')
            const isSelected = this.selectedDates.includes(dateString)

            if (!isCurrentMonth) {
                cell.classList.add('worship__duplicate-calendar-day--other-month')
            }

            if (isPast || isTooFar) {
                cell.classList.add('worship__duplicate-calendar-day--disabled')
            } else {
                cell.addEventListener('click', () => {
                    console.log("Date clicked:", dateString)
                    this.toggleDate(dateString)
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
                    // Parse date string properly to avoid timezone issues
                    const [year, month, day] = date.split('-').map(Number)
                    const parsedDate = new Date(year, month - 1, day) // month is 0-indexed
                    const formattedDate = parsedDate.toLocaleDateString('fr-FR')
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

    initializeModeOptions() {
        console.log("Initializing mode options...")
        const modeInputs = this.element.querySelectorAll('input[type="radio"][name*="recurrenceType"]')
        console.log("Found mode inputs:", modeInputs.length)

        if (this.hasModeOptionTarget && modeInputs.length > 0) {
            modeInputs.forEach(input => {
                input.addEventListener('change', () => {
                    console.log("Mode option changed:", input.value)
                })
            })
        }
    }

    updatePhotosPreview() {
        console.log("Updating photos preview...")
        if (!this.hasPhotosPreviewTarget || !this.hasDuplicatePhotosCheckboxTarget) {
            return
        }

        const isChecked = this.duplicatePhotosCheckboxTarget.checked
        const previewItems = this.photosPreviewTarget.querySelectorAll('.worship__duplicate-photo-preview-item')

        previewItems.forEach(item => {
            if (isChecked) {
                item.classList.remove('worship__duplicate-photo-preview-item--disabled')
                item.setAttribute('title', 'Cette photo sera dupliquée')
            } else {
                item.classList.add('worship__duplicate-photo-preview-item--disabled')
                item.setAttribute('title', 'Cette photo ne sera pas dupliquée')
            }
        })
    }

    clearSelection() {
        console.log("Clearing selection...")
        this.selectedDates = []
        this.updateSelectedDatesDisplay()
        this.updateSelectedDatesInput()
        this.generateCalendar()
    }

    selectAllVisible() {
        console.log("Selecting all visible dates...")
        const today = new Date()
        today.setHours(0, 0, 0, 0)
        const maxDate = new Date()
        maxDate.setMonth(maxDate.getMonth() + 6)

        // Clear current selection
        this.selectedDates = []

        // Add all valid dates of current month
        const year = this.currentDate.getFullYear()
        const month = this.currentDate.getMonth()
        const daysInMonth = new Date(year, month + 1, 0).getDate()

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day)
            if (date >= today && date <= maxDate) {
                const dateString = date.getFullYear() + '-' +
                    String(date.getMonth() + 1).padStart(2, '0') + '-' +
                    String(date.getDate()).padStart(2, '0')
                this.selectedDates.push(dateString)
            }
        }

        this.updateSelectedDatesDisplay()
        this.updateSelectedDatesInput()
        this.generateCalendar()
    }

    scrollToAlertsIfNeeded() {
        if (this.hasAlertsContainerTarget && this.alertsContainerTarget.children.length > 0) {
            setTimeout(() => {
                this.alertsContainerTarget.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                })
            }, 100)
        }
    }

    submitForm() {
        console.log("Submit form triggered")
        console.log("Selected dates:", this.selectedDates)

        // Mettre à jour le champ caché avec les dates sélectionnées
        this.updateSelectedDatesInput()

        // Soumettre le formulaire
        this.element.submit()
    }
}
