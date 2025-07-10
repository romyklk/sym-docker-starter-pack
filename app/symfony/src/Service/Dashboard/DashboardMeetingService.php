<?php

namespace App\Service\Dashboard;

use App\Entity\Entite;
use App\Entity\Meeting;
use App\Enum\MeetingModeEnum;
use App\Repository\MeetingRepository;

/**
 * Service spécialisé pour la gestion des meetings dans le dashboard.
 * Respecte le principe de responsabilité unique (SRP).
 */
class DashboardMeetingService
{
    public function __construct(
        private readonly MeetingRepository $meetingRepository,
    ) {
    }

    /**
     * Récupère les prochains meetings confirmés formatés pour le dashboard.
     *
     * @param Entite|null $entite L'entité concernée
     * @param int         $limit  Le nombre maximum de meetings à récupérer
     *
     * @return array{success: bool, meetings: array<array{datetime: string, status: string, statusClass: string, type: string, typeClass: string, typeIcon: string, title: string, personName: string, location: string}>}
     */
    public function getUpcomingConfirmedMeetings(?Entite $entite, int $limit = 3): array
    {
        $meetings = [];

        if ($entite) {
            $upcomingMeetings = $this->meetingRepository->findUpcomingConfirmedMeetings($entite, $limit);

            foreach ($upcomingMeetings as $meeting) {
                $meetings[] = $this->formatMeetingForDashboard($meeting);
            }
        }

        return [
            'success' => true,
            'meetings' => $meetings,
        ];
    }

    /**
     * Formate un meeting pour l'affichage dans le dashboard.
     *
     * @param Meeting $meeting Le meeting à formater
     *
     * @return array{datetime: string, status: string, statusClass: string, type: string, typeClass: string, typeIcon: string, title: string, personName: string, location: string}
     */
    private function formatMeetingForDashboard(Meeting $meeting): array
    {
        // Récupérer la première availability (les meetings ont au moins une availability)
        $availability = $meeting->getAvailabilities()->first();
        $dateStart = $availability ? $availability->getDateStart() : null;

        // Formater la date et heure
        $datetime = $this->formatDateTime($dateStart);

        // Déterminer le type et les classes CSS
        $typeInfo = $this->getMeetingTypeInfo($meeting->getMode());

        // Déterminer la localisation
        $location = $this->getMeetingLocation($meeting);

        // Nom de la personne
        $personName = trim($meeting->getFirstName().' '.$meeting->getLastName());
        if (empty($personName) && $meeting->getMember()) {
            $personName = trim($meeting->getMember()->getFirstName().' '.$meeting->getMember()->getLastName());
        }

        return [
            'datetime' => $datetime,
            'status' => 'Confirmé',
            'statusClass' => 'entity__dashboard-rdv-status--confirmed',
            'type' => $typeInfo['type'],
            'typeClass' => $typeInfo['typeClass'],
            'typeIcon' => $typeInfo['typeIcon'],
            'title' => $meeting->getSubject() ?: 'Rendez-vous',
            'personName' => $personName ?: 'Non renseigné',
            'location' => $location,
        ];
    }

    /**
     * Formate la date et heure pour l'affichage.
     */
    private function formatDateTime(?\DateTimeImmutable $dateTime): string
    {
        if (!$dateTime) {
            return 'Date non définie';
        }

        $now = new \DateTimeImmutable();
        $today = $now->format('Y-m-d');
        $tomorrow = $now->modify('+1 day')->format('Y-m-d');
        $meetingDate = $dateTime->format('Y-m-d');

        $time = $dateTime->format('H:i');

        return match ($meetingDate) {
            $today => "Aujourd'hui à {$time}",
            $tomorrow => "Demain à {$time}",
            default => $dateTime->format('d M Y')." à {$time}",
        };
    }

    /**
     * Récupère les informations de type de meeting.
     *
     * @return array{type: string, typeClass: string, typeIcon: string}
     */
    private function getMeetingTypeInfo(?MeetingModeEnum $mode): array
    {
        return match ($mode) {
            MeetingModeEnum::PRESENTIEL => [
                'type' => 'Présentiel',
                'typeClass' => 'entity__dashboard-rdv-type--physical',
                'typeIcon' => 'fas fa-building fa-lg',
            ],
            MeetingModeEnum::TELEPHONE => [
                'type' => 'Téléphone',
                'typeClass' => 'entity__dashboard-rdv-type--phone',
                'typeIcon' => 'fas fa-phone-alt fa-lg',
            ],
            MeetingModeEnum::VISIO => [
                'type' => 'Visioconférence',
                'typeClass' => 'entity__dashboard-rdv-type--video',
                'typeIcon' => 'fas fa-video fa-lg',
            ],
            default => [
                'type' => 'Présentiel',
                'typeClass' => 'entity__dashboard-rdv-type--physical',
                'typeIcon' => 'fas fa-building fa-lg',
            ],
        };
    }

    /**
     * Détermine la localisation du meeting.
     */
    private function getMeetingLocation(Meeting $meeting): string
    {
        return match ($meeting->getMode()) {
            MeetingModeEnum::PRESENTIEL => $this->getEntityAddress($meeting->getEntite()),
            MeetingModeEnum::TELEPHONE => 'Appel téléphonique',
            MeetingModeEnum::VISIO => 'Visioconférence (Zoom / WhatsApp)',
            default => $this->getEntityAddress($meeting->getEntite()),
        };
    }

    /**
     * Récupère l'adresse formatée de l'entité.
     */
    private function getEntityAddress(?Entite $entite): string
    {
        if (!$entite || !$entite->getAddress()) {
            return 'Siège de l\'entité';
        }

        $address = $entite->getAddress();
        $parts = array_filter([
            $address->getStreet(),
            $address->getCity(),
            $address->getPostalCode(),
        ]);

        return !empty($parts) ? implode(', ', $parts) : 'Siège de l\'entité';
    }
}
