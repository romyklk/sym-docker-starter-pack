<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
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
}
