<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Enum\MeetingStatusEnum;
use App\Message\MeetingCanceledMessage;
use App\Message\MeetingCreatedMessage;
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

        // Dispatch du message pour l'envoi d'email
        $meetingMessage = new MeetingCreatedMessage($meeting);
        $this->messageBus->dispatch($meetingMessage);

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
     * Calcule le nombre de places disponibles pour un événement.
     */
    public function calculateAvailablePlaces(Availability $availability): ?int
    {
        $maxPlaces = $availability->getMaxMeeting();

        if (null === $maxPlaces) {
            return null;
        }
        $reservedPlaces = $this->countReservedPlacesForAvailability($availability);

        if ($reservedPlaces > $maxPlaces) {
            $reservedPlaces = $maxPlaces;
        }

        return max(0, $maxPlaces - $reservedPlaces);
    }

    /**
     * Détermine si le formulaire de réservation doit être affiché.
     */
    public function shouldShowReservationForm(User $user, Availability $availability): bool
    {
        if ($this->hasUserReservationForAvailability($user, $availability)) {
            return false;
        }

        $availablePlaces = $this->calculateAvailablePlaces($availability);

        return null === $availablePlaces || $availablePlaces > 0;
    }

    /**
     * Génère un message à afficher si le formulaire est caché.
     *
     * @return array<string, string>|null
     */
    public function getReservationFormMessage(User $user, Availability $availability): ?array
    {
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
     * @param array<int, string> $statuses
     *
     * @return array<int, Meeting>
     */
    public function getUserMeetingsByStatus(User $user, array $statuses = []): array
    {
        return $this->meetingRepository->getUserMeetingsByStatus($user, $statuses);
    }

    /**
     * Annule une réservation.
     * Si l'événement n'est pas encore terminé, met à jour le nombre de places disponibles.
     */
    public function cancelMeeting(Meeting $meeting): void
    {
        // Récupérer le nombre de personnes de la réservation
        $numberOfPeople = $meeting->getNumberOfPeople() ?: 0;

        // Mettre à jour le statut de la réservation
        $meeting->setStatus(MeetingStatusEnum::CANCELED);
        $this->entityManager->persist($meeting);

        // Mettre à jour le nombre de places disponibles pour chaque disponibilité associée
        // si l'événement n'est pas encore terminé
        $now = new \DateTimeImmutable();
        foreach ($meeting->getAvailabilities() as $availability) {
            // Vérifier si l'événement n'est pas encore terminé
            if ($availability->getDateEnd() > $now) {
                // Augmenter le nombre de places disponibles
                $currentMaxMeeting = $availability->getMaxMeeting();
                if (null !== $currentMaxMeeting) {
                    $availability->setMaxMeeting($currentMaxMeeting + $numberOfPeople);
                    $this->entityManager->persist($availability);
                }
            }
        }

        $this->entityManager->flush();

        // Dispatch du message pour l'envoi d'email
        $meetingMessage = new MeetingCanceledMessage($meeting);
        $this->messageBus->dispatch($meetingMessage);

        $this->flashMessageService->addFlashMessage('success', 'Votre réservation a été annulée avec succès. Les places ont été libérées pour d\'autres participants.');
    }

    /**
     * Obtient les informations détaillées d'une réservation pour l'affichage.
     *
     * @return array<string, mixed>
     */
    public function getMeetingDetails(Meeting $meeting): array
    {
        $availability = $meeting->getAvailabilities()->first() ?: null;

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
