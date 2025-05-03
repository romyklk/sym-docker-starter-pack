<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Enum\MeetingStatusEnum;
use App\Repository\MeetingRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class MeetingManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public MeetingRepository $meetingRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Meeting[]
     */
    public function getMeeting(Entite $entite): array
    {
        return $this->meetingRepository->getByEntite($entite);
    }

    public function create(Meeting $meeting): void
    {
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.create');
    }

    public function edit(Meeting $meeting): void
    {
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.edit');
    }

    public function delete(Meeting $meeting): void
    {
        $this->entityManager->remove($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.delete');
    }

    /**
     * Vérifie si un utilisateur a déjà une réservation pour un événement spécifique.
     */
    public function hasUserReservationForAvailability(User $user, Availability $availability): bool
    {
        return $this->meetingRepository->hasUserReservationForAvailability($user, $availability);
    }

    /**
     * Calcule le nombre de places réservées pour un événement.
     */
    public function countReservedPlacesForAvailability(Availability $availability): int
    {
        return $this->meetingRepository->countPeopleByAvailability($availability);
    }

    /**
     * Calcule le nombre de places disponibles pour un événement
     * Retourne null si le nombre maximum de places n'est pas défini.
     */
    public function calculateAvailablePlaces(Availability $availability): ?int
    {
        $maxPlaces = $availability->getMaxMeeting();

        // Si le nombre maximum de places n'est pas défini, retourner null
        if (null === $maxPlaces) {
            return null;
        }

        // Calculer le nombre de places réservées
        $reservedPlaces = $this->countReservedPlacesForAvailability($availability);

        // Si le nombre de places réservées dépasse le maximum, plafonner à maxMeeting
        if ($reservedPlaces > $maxPlaces) {
            $reservedPlaces = $maxPlaces;
        }

        // Calculer le nombre de places disponibles (ne peut pas être négatif)
        return max(0, $maxPlaces - $reservedPlaces);
    }

    /**
     * Détermine si le formulaire de réservation doit être affiché
     * Le formulaire est caché si l'utilisateur a déjà une réservation ou si l'événement est complet.
     */
    public function shouldShowReservationForm(User $user, Availability $availability): bool
    {
        // Vérifier si l'utilisateur a déjà une réservation
        if ($this->hasUserReservationForAvailability($user, $availability)) {
            return false;
        }

        // Calculer le nombre de places disponibles
        $availablePlaces = $this->calculateAvailablePlaces($availability);

        // Afficher le formulaire si le nombre de places n'est pas défini ou s'il reste des places
        return null === $availablePlaces || $availablePlaces > 0;
    }

    /**
     * Génère un message à afficher si le formulaire est caché
     * Retourne null si le formulaire doit être affiché.
     *
     * @return array<string, string>|null
     */
    public function getReservationFormMessage(User $user, Availability $availability): ?array
    {
        // Vérifier si l'utilisateur a déjà une réservation
        if ($this->hasUserReservationForAvailability($user, $availability)) {
            return [
                'type' => 'info',
                'content' => 'Vous avez déjà une réservation pour cet événement.',
            ];
        }

        // Calculer le nombre de places disponibles
        $availablePlaces = $this->calculateAvailablePlaces($availability);

        // Afficher un message si l'événement est complet
        if (null !== $availablePlaces && $availablePlaces <= 0) {
            return [
                'type' => 'danger',
                'content' => 'Cet événement est complet. Aucune place n\'est disponible.',
            ];
        }

        // Aucun message à afficher si le formulaire doit être affiché
        return null;
    }

    /**
     * Récupère toutes les réservations d'un utilisateur.
     *
     * @return array<int, array<string, mixed>|Meeting>
     */
    public function getUserMeetings(User $user): array
    {
        return $this->meetingRepository->getUserMeetingsWithDetails($user);
    }

    /**
     * Récupère les réservations d'un utilisateur filtrées par statut.
     *
     * @param array<int, string> $statuses Liste des statuts à inclure
     *
     * @return array<int, Meeting>
     */
    public function getUserMeetingsByStatus(User $user, array $statuses = []): array
    {
        return $this->meetingRepository->getUserMeetingsByStatus($user, $statuses);
    }

    /**
     * Annule une réservation (change son statut en CANCELED).
     */
    public function cancelMeeting(Meeting $meeting): void
    {
        $meeting->setStatus(MeetingStatusEnum::CANCELED);
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'Votre réservation a été annulée avec succès.');
    }

    /**
     * Obtient les informations détaillées d'une réservation pour l'affichage.
     *
     * @return array<string, mixed>
     */
    public function getMeetingDetails(Meeting $meeting): array
    {
        // Récupérer l'événement associé (première disponibilité)
        $availability = $meeting->getAvailabilities()->first() ?: null;

        // Construire le tableau de détails
        return [
            'id' => $meeting->getId(),
            'status' => $meeting->getStatus(),
            'mode' => $meeting->getMode(),
            'type' => $meeting->getType(),
            'numberOfPeople' => $meeting->getNumberOfPeople(),
            'createdAt' => $meeting->getCreatedAt(),
            'subject' => $meeting->getSubject(),
            'description' => $meeting->getDescription(),
            'availability' => $availability,
            'canCancel' => $this->canCancelMeeting($meeting),
        ];
    }

    /**
     * Détermine si une réservation peut être annulée.
     * Une réservation peut être annulée si elle n'est pas déjà annulée ou archivée
     * et si l'événement n'est pas déjà passé.
     */
    public function canCancelMeeting(Meeting $meeting): bool
    {
        // Vérifier si la réservation n'est pas déjà annulée ou archivée
        if (MeetingStatusEnum::CANCELED === $meeting->getStatus()
            || MeetingStatusEnum::ARCHIVED === $meeting->getStatus()) {
            return false;
        }

        // Vérifier si l'événement n'est pas déjà passé
        $availability = $meeting->getAvailabilities()->first();
        if ($availability && $availability->getDateEnd() && $availability->getDateEnd() < new \DateTime()) {
            return false;
        }

        return true;
    }
}
