import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        events: Array,
        height: String,
        autoHeight: Boolean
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
            const height = this.hasHeightValue ? this.heightValue : 'auto';
            const autoHeight = this.hasAutoHeightValue ? this.autoHeightValue : true;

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
                height: autoHeight ? 'auto' : height,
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
                    // Vérifier le type d'événement
                    const eventType = info.event.extendedProps.type;

                    if (eventType === 'worship') {
                        // C'est un culte, rediriger vers la page de détails du culte
                        const worshipId = info.event.id.replace('worship_', '');
                        window.location.href = `/middle/user/profil/${locale}/account/worshipdetail/${worshipId}`;
                    } else {
                        // C'est une disponibilité, rediriger vers la page de détails
                        const eventId = info.event.id.replace('availability_', '');
                        window.location.href = `/middle/user/profil/${locale}/account/eventdetail/${eventId}`;
                    }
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
