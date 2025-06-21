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

    static values = {
        monthNames: Array,
        dayNames: Array,
        noDatesMessage: String,
        selectOneMessage: String,
        locale: String
    }

    connect() {
        this.selectedDates = []
        this.currentDate = new Date()
        this.currentDate.setDate(1) // Premier jour du mois

        this.initializeEventListeners()
        this.generateCalendar()
        this.updateSelectionMode()
        this.updateTimeFields()
    }

    initializeEventListeners() {

        // Gestion du mode de sélection
        const selectionModeInputs = this.element.querySelectorAll('input[name="duplicate_availability[selectionMode]"]')
        selectionModeInputs.forEach(radio => {
            radio.addEventListener('change', () => {
                this.updateSelectionMode()
            })
        })

        // Gestion des horaires
        const keepOriginalTimesInput = this.element.querySelector('input[name="duplicate_availability[keepOriginalTimes]"]')
        if (keepOriginalTimesInput) {
            keepOriginalTimesInput.addEventListener('change', () => {
                this.updateTimeFields()
            })
        }
    }

    updateSelectionMode() {
        const selectedMode = this.element.querySelector('input[name="duplicate_availability[selectionMode]"]:checked')?.value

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
        if (!this.hasCalendarGridTarget) {
            console.error("Calendar grid target not found!")
            return
        }

        this.calendarGridTarget.innerHTML = ''

        // Afficher le mois/année actuel avec les traductions
        const monthNames = this.monthNamesValue || ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December']
        if (this.hasCurrentMonthTarget) {
            this.currentMonthTarget.textContent = monthNames[this.currentDate.getMonth()] + ' ' + this.currentDate.getFullYear()
        }

        // En-têtes des jours avec les traductions
        const dayHeaders = this.dayNamesValue || ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']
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
            const cellDate = new Date(startDate.getFullYear(), startDate.getMonth(), startDate.getDate() + i)

            const cell = document.createElement('div')
            cell.className = 'availability__duplicate-calendar-day'
            cell.textContent = cellDate.getDate()

            const today = new Date()
            today.setHours(0, 0, 0, 0)

            const maxDate = new Date()
            maxDate.setMonth(today.getMonth() + 6)
            maxDate.setDate(today.getDate())
            maxDate.setHours(23, 59, 59, 999)

            // Normaliser cellDate pour comparaison
            const normalizedCellDate = new Date(cellDate.getFullYear(), cellDate.getMonth(), cellDate.getDate())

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
    }

    toggleDate(dateString) {
        const index = this.selectedDates.indexOf(dateString)
        if (index > -1) {
            this.selectedDates.splice(index, 1)
        } else {
            this.selectedDates.push(dateString)
        }

        this.updateSelectedDatesDisplay()
        this.updateSelectedDatesInput()
        this.generateCalendar() // Regenerate to update selected state
    }

    removeDate(event) {
        const dateString = event.params.date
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
            const noDatesMessage = this.noDatesMessageValue || 'No dates selected'
            this.selectedDatesContainerTarget.innerHTML = `<em class="text-muted">${noDatesMessage}</em>`
        } else {
            const locale = this.localeValue === 'en' ? 'en-US' : 'fr-FR'

            this.selectedDatesContainerTarget.innerHTML = this.selectedDates
                .sort()
                .map(date => {
                    const formattedDate = new Date(date).toLocaleDateString(locale)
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
        } else {
            console.error("Selected dates input target not found!")
        }
    }

    prevMonth() {
        this.currentDate.setMonth(this.currentDate.getMonth() - 1)
        this.generateCalendar()
    }

    nextMonth() {
        const maxDate = new Date()
        maxDate.setMonth(maxDate.getMonth() + 6)

        if (this.currentDate < maxDate) {
            this.currentDate.setMonth(this.currentDate.getMonth() + 1)
            this.generateCalendar()
        }
    }

    submitForm(event) {
        // Validation côté client avant soumission
        const selectedMode = this.element.querySelector('input[name="duplicate_availability[selectionMode]"]:checked')?.value

        if (selectedMode === 'manual') {
            if (this.selectedDates.length === 0) {
                event.preventDefault()

                const selectOneMessage = this.selectOneMessageValue || 'Please select at least one date.'
                const alertDiv = document.createElement('div')
                alertDiv.className = 'alert alert-danger mt-3'
                alertDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${selectOneMessage}`

                const form = this.element
                form.insertBefore(alertDiv, form.firstChild)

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
