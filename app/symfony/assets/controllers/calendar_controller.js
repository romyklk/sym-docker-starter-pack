import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        events: Array
    }

    calendar = null;

    connect() {
        if (typeof FullCalendar === 'undefined') {
            console.error('FullCalendar is not loaded');
            return;
        }

        try {
            const events = this.eventsValue || [];
            const locale = document.documentElement.lang || 'fr';

            this.calendar = new FullCalendar.Calendar(this.element, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                locale: locale,
                events: events,
                displayEventTime: false, 
                displayEventEnd: false, 
                buttonText: {
                    today: "Aujourd'hui",
                    month: 'Mois',
                    week: 'Semaine'
                },
                firstDay: 1, 
                height: 'auto',
                views: {
                    dayGridMonth: {
                        dayMaxEvents: 2, 
                    },
                    dayGridWeek: {
                        dayMaxEvents: false 
                    }
                },
                eventDisplay: 'block', 
                eventClick: (info) => {
                    window.location.href = `/middle/user/profil/${locale}/account/eventdetail/${info.event.id}`;
                }
            });

            this.calendar.render();
        } catch (error) {
            console.error('Error initializing calendar:', error);
        }
    }

    disconnect() {
        if (this.calendar) {
            this.calendar.destroy();
        }
    }
}
