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
                displayEventTime: false, // Désactiver l'affichage automatique de l'heure
                displayEventEnd: false,  // Désactiver l'affichage de l'heure de fin
                buttonText: {
                    today: "Aujourd'hui",
                    month: 'Mois',
                    week: 'Semaine'
                },
                firstDay: 1, // Lundi comme premier jour de la semaine
                height: 'auto',
                views: {
                    dayGridMonth: {
                        dayMaxEvents: 2, // Limiter le nombre d'événements en vue mois
                    },
                    dayGridWeek: {
                        dayMaxEvents: false // Afficher tous les événements en vue semaine
                    }
                },
                eventDisplay: 'block', // Afficher les événements sous forme de bloc
                eventClick: (info) => {
                    // Utiliser la route alternative qui ne nécessite pas l'ID de l'utilisateur
                    // Cette route a été ajoutée dans le contrôleur PHP pour assurer la compatibilité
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
