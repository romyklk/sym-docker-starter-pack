import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.currentDate = new Date()
        this.eventsData = {} // Stockage des événements par date
        this.loadUpcomingWorships()
        this.renderCalendar()
        this.loadCalendarEvents()
        this.setupNavigation()
        this.setupDayClickHandlers()
    }

    setupNavigation() {
        document.getElementById('prevMonth')?.addEventListener('click', () => {
            this.currentDate.setMonth(this.currentDate.getMonth() - 1)
            this.renderCalendar()
            this.loadCalendarEvents()
        })

        document.getElementById('nextMonth')?.addEventListener('click', () => {
            this.currentDate.setMonth(this.currentDate.getMonth() + 1)
            this.renderCalendar()
            this.loadCalendarEvents()
        })
    }

    setupDayClickHandlers() {
        // Le popover natif se ferme automatiquement, pas besoin de gestionnaire global
    }

    renderCalendar() {
        const monthNames = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
            'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre']

        const monthTitle = document.getElementById('monthTitle')
        if (monthTitle) {
            monthTitle.textContent = `${monthNames[this.currentDate.getMonth()]} ${this.currentDate.getFullYear()}`
        }

        const firstDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), 1)
        const lastDay = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 0)
        const daysInMonth = lastDay.getDate()
        const startingDay = firstDay.getDay()

        let calendarHTML = ''

        // Jours vides au début
        for (let i = 0; i < startingDay; i++) {
            calendarHTML += '<div class="entity__dashboard-calendar-day empty"></div>'
        }

        // Jours du mois
        for (let day = 1; day <= daysInMonth; day++) {
            const isToday = this.isToday(day)
            const todayClass = isToday ? ' today' : ''
            const dateStr = `${this.currentDate.getFullYear()}-${(this.currentDate.getMonth() + 1).toString().padStart(2, '0')}-${day.toString().padStart(2, '0')}`

            calendarHTML += `
                <div class="entity__dashboard-calendar-day${todayClass}" data-date="${dateStr}">
                    <span class="day-number">${day}</span>
                </div>
            `
        }

        const calendarDays = document.getElementById('calendarDays')
        if (calendarDays) {
            calendarDays.innerHTML = calendarHTML
        }

        // Réattacher les event listeners après le rendu
        this.attachDayClickListeners()
    }

    attachDayClickListeners() {
        document.querySelectorAll('.entity__dashboard-calendar-day:not(.empty)').forEach(day => {
            day.addEventListener('click', (e) => {
                e.stopPropagation()
                const date = day.getAttribute('data-date')
                if (this.eventsData[date] && this.eventsData[date].length > 0) {
                    this.showNativePopover(this.eventsData[date], date)
                }
            })
        })
    }

    showNativePopover(events, date) {
        const popover = document.getElementById('eventsPopover')
        const popoverContent = document.getElementById('popoverContent')
        const popoverTitle = document.getElementById('popoverTitle')

        if (!popover || !popoverContent || !popoverTitle) return

        // Formatage de la date
        const dateObj = new Date(date)
        const dateFormatted = dateObj.toLocaleDateString('fr-FR', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        })

        // Capitaliser la première lettre
        const capitalizedDate = dateFormatted.charAt(0).toUpperCase() + dateFormatted.slice(1)
        popoverTitle.textContent = capitalizedDate

        if (events.length === 0) {
            popoverContent.innerHTML = '<div class="entity__calendar-no-events">Aucun événement prévu pour cette date.</div>'
        } else {
            popoverContent.innerHTML = events.map(event => {
                const eventTypeLabel = event.type === 'worship' ? 'Culte' : 'Rendez-vous'
                const timeSlot = this.formatTimeSlot(event.startTime, event.endTime)

                return `
                    <div class="entity__calendar-event ${event.type}">
                        <div class="entity__calendar-event-header">
                            <div class="entity__calendar-event-type">
                                ${event.type === 'worship' ? '⛪' : '📅'} ${eventTypeLabel}
                            </div>
                            ${timeSlot ? `
                                <div class="entity__calendar-event-time-header">
                                    <svg class="entity__calendar-event-time-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    ${timeSlot}
                                </div>
                            ` : ''}
                        </div>
                        <div class="entity__calendar-event-body">
                            <h4 class="entity__calendar-event-title">${event.title}</h4>
                        </div>
                    </div>
                `
            }).join('')
        }

        // Afficher le popover
        popover.showPopover()
    }

    formatTimeSlot(startTime, endTime) {
        if (!startTime) return null

        if (endTime && endTime !== startTime) {
            return `${startTime} - ${endTime}`
        }
        return `À partir de ${startTime}`
    }

    closePopover() {
        const popover = document.getElementById('eventsPopover')
        if (popover) {
            popover.hidePopover()
        }
    }

    isToday(day) {
        const today = new Date()
        return today.getDate() === day &&
            today.getMonth() === this.currentDate.getMonth() &&
            today.getFullYear() === this.currentDate.getFullYear()
    }

    async loadCalendarEvents() {
        try {
            const year = this.currentDate.getFullYear()
            const month = this.currentDate.getMonth() + 1
            const response = await fetch(`/dashboard/charts/calendar/${year}/${month}`)
            const data = await response.json()

            if (data.success) {
                this.displayEvents(data.events)
            }
        } catch (error) {
            console.error('Erreur:', error)
        }
    }

    displayEvents(events) {
        // Réinitialiser les données et les styles
        this.eventsData = {}
        document.querySelectorAll('.entity__dashboard-calendar-day').forEach(day => {
            day.classList.remove('has-events')
        })

        // Grouper les événements par date
        events.forEach(event => {
            if (!this.eventsData[event.start]) {
                this.eventsData[event.start] = []
            }
            this.eventsData[event.start].push(event)
        })

        // Appliquer le style indigo aux jours avec événements
        Object.keys(this.eventsData).forEach(date => {
            const dayElement = document.querySelector(`[data-date="${date}"]`)
            if (dayElement) {
                dayElement.classList.add('has-events')
            }
        })
    }

    async loadUpcomingWorships() {
        try {
            const response = await fetch('/dashboard/charts/upcoming-worships')
            const data = await response.json()

            if (data.success) {
                this.displayUpcomingWorships(data.worships)
            }
        } catch (error) {
            console.error('Erreur:', error)
            const container = document.getElementById('upcomingWorships')
            if (container) {
                container.innerHTML = '<div class="error">Erreur de chargement</div>'
            }
        }
    }

    displayUpcomingWorships(worships) {
        const container = document.getElementById('upcomingWorships')
        if (!container) return

        if (worships.length === 0) {
            container.innerHTML = '<div class="no-events">Aucun culte programmé</div>'
            return
        }

        let html = ''
        worships.forEach(worship => {
            const date = new Date(worship.date)
            const day = date.getDate()
            const month = date.toLocaleDateString('fr-FR', { month: 'short' })

            html += `
                <div class="entity__dashboard-event">
                    <div class="entity__dashboard-event-date">
                        <div class="entity__dashboard-event-day">${day}</div>
                        <div class="entity__dashboard-event-month">${month}</div>
                    </div>
                    <div class="entity__dashboard-event-content">
                        <h4 class="entity__dashboard-event-title">${worship.title}</h4>
                        <p class="entity__dashboard-event-time">${worship.time}</p>
                    </div>
                </div>
            `
        })

        container.innerHTML = html
    }
}
