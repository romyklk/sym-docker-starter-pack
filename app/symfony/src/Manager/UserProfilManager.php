<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Meeting;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserProfilManager
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TokenStorageInterface $tokenStorage,
        private readonly AuthorizationCheckerInterface $authChecker,
        private readonly UserRepository $userRepository,
        private readonly TranslatorInterface $translator,
        private readonly MeetingManager $meetingManager,
    ) {
    }

    public function getCurrentUser(): ?User
    {
        $token = $this->tokenStorage->getToken();
        if (!$token) {
            return null;
        }

        $user = $token->getUser();

        return $user instanceof User ? $user : null;
    }

    /**
     * @throws AccessDeniedException
     */
    public function checkUserAuthorizationForPictureUpload(User $targetUser): void
    {
        $currentUser = $this->getCurrentUser();

        if (!$currentUser) {
            throw new AccessDeniedException($this->translator->trans('app.userProfil.flash.error.not_logged_in'));
            // Message de base : Utilisateur non connecté
        }

        if ($currentUser->getId() !== $targetUser->getId() && !$this->authChecker->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedException($this->translator->trans('app.userProfil.flash.error.not_authorized'));
            // Message de base : Vous n'êtes pas autorisé à modifier cette image de profil
        }
    }

    /**
     * @throws \Exception
     */
    public function uploadProfilePicture(User $user, ?UploadedFile $file): void
    {
        if (!$file) {
            throw new \Exception($this->translator->trans('app.userProfil.flash.error.no_file'));
            // Message de base : Aucun fichier n'a été téléchargé
        }

        try {
            $oldPicture = $user->getPicture();
            $user->setPictureFile($file);
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            $user->setPictureFile(null);
        } catch (\Exception $e) {
            throw new \Exception($this->translator->trans('app.userProfil.flash.error.upload_failed').': '.$e->getMessage());
        }
    }

    public function getProfilePictureUrl(Request $request, User $user): string
    {
        return $request->getUriForPath('/uploads/members/'.$user->getPicture());
    }

    /* availability & meeting */

    /**
     * Récupère les disponibilités de l'entité du membre connecté.
     *
     * @return array<int, Availability>
     */
    public function getUserEntiteAvailabilities(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        $query = $this->userRepository->findAvailabilitiesForUserEntite($user);
        $availabilities = $query->getResult();

        return $availabilities;
    }

    /**
     * Récupère le nombre d'événements à venir à partir d'aujourd'hui.
     */
    public function getUpcomingEventsCount(User $user): int
    {
        if (!$user->getEntite()) {
            return 0;
        }

        return $this->userRepository->countUpcomingEventsForUserEntite($user);
    }

    /**
     * Récupère la liste des événements à venir pour le mois en cours.
     *
     * @return array<int, Availability>
     */
    public function getUpcomingEventsForCurrentMonth(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        return $this->userRepository->findUpcomingEventsForCurrentMonth($user);
    }

    /**
     * Récupère les détails d'une disponibilité pour un utilisateur.
     */
    public function getAvailabilityDetails(User $user, int $availabilityId): ?Availability
    {
        if (!$user->getEntite()) {
            return null;
        }

        return $this->entityManager->getRepository(Availability::class)
            ->findOneBy([
                'id' => $availabilityId,
                'entite' => $user->getEntite(),
            ]);
    }

    /**
     * Récupère uniquement les disponibilités futures pour l'entité du membre connecté.
     *
     * @return array<int, Availability>
     */
    public function getUserEntiteFutureAvailabilities(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        $query = $this->userRepository->findFutureAvailabilitiesForUserEntite($user);
        $availabilities = $query->getResult();

        return $availabilities;
    }

    /**
     * Récupère les disponibilités futures groupées par responsable avec statistiques.
     * Filtre automatiquement les responsables qui n'ont aucun créneau disponible.
     *
     * @return array<string, array{
     *   responsable: string,
     *   availableSlots: int,
     *   nextDate: ?\DateTimeImmutable,
     *   availabilities: array<Availability>
     * }>
     */
    public function getUserEntiteFutureAvailabilitiesGroupedByResponsable(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        $availabilities = $this->getUserEntiteFutureAvailabilities($user);
        $grouped = [];

        foreach ($availabilities as $availability) {
            $responsableName = $this->getResponsableName($availability);

            if (!isset($grouped[$responsableName])) {
                $grouped[$responsableName] = $this->initializeGroupData($responsableName);
            }

            $this->addAvailabilityToGroup($grouped[$responsableName], $availability);
        }

        // Filtrer les responsables qui n'ont aucun créneau disponible
        $filtered = array_filter($grouped, function ($groupData) {
            return $groupData['availableSlots'] > 0;
        });

        ksort($filtered);

        return $filtered;
    }

    public function getResponsableName(Availability $availability): string
    {
        if ($availability->getMember()) {
            return trim($availability->getMember()->getFirstName().' '.$availability->getMember()->getLastName());
        }

        return $availability->getName();
    }

    /**
     * Initialise la structure de données pour un groupe de responsable.
     *
     * @return array<string, mixed>
     */
    private function initializeGroupData(string $responsableName): array
    {
        return [
            'responsable' => $responsableName,
            'availableSlots' => 0,                    // Nombre total de créneaux disponibles
            'nextDate' => null,                       // Prochaine date disponible
            'availabilities' => [],                   // Liste des disponibilités
        ];
    }

    /**
     * Ajoute une disponibilité à un groupe existant.
     *
     * @param array<string, mixed> $groupData
     */
    /**
     * Ajoute une disponibilité à un groupe et met à jour ses données.
     *
     * @param array<string, mixed> &$groupData
     *
     * @param-out array<string, mixed> $groupData
     */
    private function addAvailabilityToGroup(array &$groupData, Availability $availability): void
    {
        $availableSlots = $this->calculateAvailableSlots($availability);

        $groupData['availableSlots'] += $availableSlots;
        $groupData['availabilities'][] = $availability;

        $this->updateNextDate($groupData, $availability);
    }

    /**
     * Calcule le nombre de créneaux disponibles pour une disponibilité.
     * Logique simplifiée : 1 créneau = 1 rendez-vous maximum.
     *
     * @return int Le nombre de créneaux disponibles (0 ou 1)
     */
    private function calculateAvailableSlots(Availability $availability): int
    {
        // Vérifier s'il y a déjà un rendez-vous actif (confirmé ou en attente) pour ce créneau
        $hasActiveAppointment = $this->meetingManager->countReservedPlacesForAvailability($availability) > 0;

        // 1 créneau = 1 rendez-vous maximum
        return $hasActiveAppointment ? 0 : 1;
    }

    /**
     * Met à jour la prochaine date disponible pour un groupe.
     *
     * @param array<string, mixed> &$groupData Les données du groupe à mettre à jour
     *
     * @param-out array<string, mixed> $groupData
     */
    private function updateNextDate(array &$groupData, Availability $availability): void
    {
        $currentDate = $availability->getDateStart();

        if ($currentDate && (!$groupData['nextDate'] || $currentDate < $groupData['nextDate'])) {
            $groupData['nextDate'] = $currentDate;
        }
    }
}
