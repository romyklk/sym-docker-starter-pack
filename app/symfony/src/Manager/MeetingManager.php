<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Enum\MeetingStatusEnum;
use App\Message\MeetingCanceledMessage;
use App\Message\MeetingConfirmedMessage;
use App\Message\MeetingCreatedMessage;
use App\Repository\MeetingRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class MeetingManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public MeetingRepository $meetingRepository,
        private readonly CsrfTokenManagerInterface $csrfTokenManager,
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

    /**
     * Récupère les rendez-vous d'une entité triés par date de création décroissante.
     *
     * @return Meeting[]
     */
    public function getMeetingsSortedByCreationDate(Entite $entite): array
    {
        return $this->meetingRepository->getMeetingsSortedByCreationDate($entite);
    }

    /**
     * Récupère un QueryBuilder pour les rendez-vous d'une entité filtrés par statut.
     */
    public function getMeetingsFilteredQueryBuilder(Entite $entite, ?string $status = 'all'): QueryBuilder
    {
        return $this->meetingRepository->getFilteredMeetingsQueryBuilder($entite, $status);
    }

    /**
     * Récupère les rendez-vous d'une entité filtrés par statut.
     *
     * @return Meeting[]
     */
    public function getMeetingsFiltered(Entite $entite, ?string $status = 'all'): array
    {
        $queryBuilder = $this->getMeetingsFilteredQueryBuilder($entite, $status);

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Initialise les données d'un rendez-vous à partir d'un utilisateur.
     */
    public function initializeMeetingFromUser(Meeting $meeting, User $user): Meeting
    {
        $meeting->setGender($user->getGender());
        $meeting->setFirstName($user->getFirstName());
        $meeting->setLastName($user->getLastName());
        $meeting->setEmail($user->getEmail());
        $meeting->setPhone($user->getPhone());

        return $meeting;
    }

    public function create(Meeting $meeting): void
    {
        $meeting->setStatus(MeetingStatusEnum::PENDING);
        $meeting->setNumberOfPeople(1); // Par défaut, on initialise à 1 personne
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
     * Récupère le meeting d'un utilisateur pour une disponibilité spécifique.
     */
    public function getUserMeetingForAvailability(User $user, Availability $availability): ?Meeting
    {
        return $this->meetingRepository->getUserMeetingForAvailability($user, $availability);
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
                'content' => 'app.meeting.form.message.reservation_exists',
                // Message de base : Vous avez déjà une réservation pour cet événement.
            ];
        }

        // Calculer le nombre de places disponibles
        $availablePlaces = $this->calculateAvailablePlaces($availability);

        // Afficher un message si l'événement est complet
        if (null !== $availablePlaces && $availablePlaces <= 0) {
            return [
                'type' => 'danger',
                'content' => 'app.meeting.form.message.event_full',
                // Message de base : Cet événement est complet. Aucune place n\'est disponible.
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
        $numberOfPeople = $meeting->getNumberOfPeople() ?: 0;

        $meeting->setStatus(MeetingStatusEnum::CANCELED);
        $this->entityManager->persist($meeting);

        $now = new \DateTimeImmutable();
        foreach ($meeting->getAvailabilities() as $availability) {
            if ($availability->getDateEnd() > $now) {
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

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.cancelledByUser');
        // Votre réservation a été annulée avec succès. Les places ont été libérées pour d\'autres participants.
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
        // On ne peut annuler que les réservations en attente (pending)
        if (MeetingStatusEnum::PENDING !== $meeting->getStatus()) {
            return false;
        }

        // Vérifier si l'événement n'est pas déjà passé
        $availability = $meeting->getAvailabilities()->first();
        if ($availability && $availability->getDateEnd() && $availability->getDateEnd() < new \DateTime()) {
            return false;
        }

        return true;
    }

    /**
     * Détermine si une réservation peut être confirmée.
     */
    public function canConfirmMeeting(Meeting $meeting): bool
    {
        // On ne peut confirmer que les réservations en attente (pending)
        if (MeetingStatusEnum::PENDING !== $meeting->getStatus()) {
            return false;
        }

        // Vérifier si l'événement n'est pas déjà passé
        $availability = $meeting->getAvailabilities()->first();
        if ($availability && $availability->getDateEnd() && $availability->getDateEnd() < new \DateTime()) {
            return false;
        }

        return true;
    }

    /**
     * Détermine si un meeting est expiré (toutes ses availabilities ont une date de fin passée).
     */
    public function isMeetingExpired(Meeting $meeting): bool
    {
        return $this->meetingRepository->isMeetingExpired($meeting);
    }

    /**
     * Met à jour le statut d'un meeting selon la valeur fournie.
     */
    public function updateMeetingStatus(
        Meeting $meeting,
        ?string $statusValue = null,
        ?string $csrfToken = null,
        string $tokenId = '',
    ): bool {
        // Validation du token CSRF
        if (null !== $csrfToken && !$this->csrfTokenManager->isTokenValid(new CsrfToken($tokenId, $csrfToken))) {
            $this->flashMessageService->addFlashMessage('error', 'app.meeting.flashMessage.errorInvalid');
            // Message de base : Un problème est survenu. Veuillez réessayer.

            return false;
        }

        // Valeur par défaut pour le status
        if (null === $statusValue) {
            $statusValue = 'pending';
            $this->flashMessageService->addFlashMessage('warning', 'app.meeting.flashMessage.warningDefault');
            // Message de base :Aucun statut fourni. Le statut "En attente" a été utilisé par défaut.
        }

        // Transformer la valeur du statut en enum
        $status = match ($statusValue) {
            'confirmed' => MeetingStatusEnum::CONFIRMED,
            'canceled' => MeetingStatusEnum::CANCELED,
            'pending' => MeetingStatusEnum::PENDING,
            'archived' => MeetingStatusEnum::ARCHIVED,
            default => null,
        };

        if (null === $status) {
            $this->flashMessageService->addFlashMessage('error', 'app.meeting.flashMessage.errorInvalidStatus: "'.$statusValue.'"');
            // Message de base : Statut invalide

            return false;
        }

        $availability = $meeting->getAvailabilities()->first();
        if ($availability && $availability->getDateEnd() && $availability->getDateEnd() < new \DateTime()) {
            if (MeetingStatusEnum::CONFIRMED === $status || MeetingStatusEnum::CANCELED === $status) {
                $this->flashMessageService->addFlashMessage('error', 'app.meeting.flashMessage.errorPastDate');
                // Message de base : Impossible de confirmer ou d\'annuler une réunion dont la date est déjà passée.

                return false;
            }
        }

        // Mettre à jour le statut du meeting
        $meeting->setStatus($status);
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        // Dispatch du message pour l'envoi d'email selon le statut
        $meetingMessage = match ($status) {
            MeetingStatusEnum::CONFIRMED => new MeetingConfirmedMessage($meeting),
            MeetingStatusEnum::CANCELED => new MeetingCanceledMessage($meeting),
            default => null,
        };

        if (null !== $meetingMessage) {
            $this->messageBus->dispatch($meetingMessage);
        }
        // Message de confirmation approprié selon le statut
        $message = match ($status) {
            MeetingStatusEnum::CONFIRMED => 'app.meeting.flashMessage.confirmed',
            MeetingStatusEnum::CANCELED => 'app.meeting.flashMessage.canceled',
            MeetingStatusEnum::PENDING => 'app.meeting.flashMessage.pending',
            MeetingStatusEnum::ARCHIVED => 'app.meeting.flashMessage.archived',
            // Message de base : La réunion a été confirmée avec succès.
            // Message de base : La réunion a été annulée avec succès.
            // Message de base : La réunion a été mise en attente.
            // Message de base : La réunion a été archivée avec succès.
        };

        $this->flashMessageService->addFlashMessage('success', $message);

        return true;
    }

    /**
     * Archive un meeting.
     */
    public function archiveMeeting(Meeting $meeting, ?string $csrfToken = null, string $tokenId = ''): bool
    {
        // Validation du token CSRF
        if (null !== $csrfToken && !$this->csrfTokenManager->isTokenValid(new CsrfToken($tokenId, $csrfToken))) {
            $this->flashMessageService->addFlashMessage('error', 'app.meeting.flashMessage.errorInvalid');
            // Message de base : Un problème est survenu. Veuillez réessayer.

            return false;
        }

        $meeting->setStatus(MeetingStatusEnum::ARCHIVED);
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.archived');
        // Message de base : La réunion a été archivée avec succès.

        return true;
    }
}
