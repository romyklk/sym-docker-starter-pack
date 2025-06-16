<?php

namespace App\Service\UserProfil;

use App\Entity\User;
use App\Manager\MeetingManager;
use App\Manager\UserProfilManager;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

/**
 * Service dédié à la gestion des disponibilités et événements.
 */
final readonly class AvailabilityService
{
    public function __construct(
        private UserProfilManager $userProfilManager,
        private MeetingManager $meetingManager,
        private UserAccessValidator $accessValidator,
        private TranslatorInterface $translator,
        private Environment $twig,
    ) {
    }

    /**
     * Récupère les disponibilités d'un responsable spécifique.
     *
     * @return array<string, mixed>
     */
    public function getResponsibleAvailabilities(string $responsableName): array
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();

        // Récupérer toutes les disponibilités futures de l'entité
        $allAvailabilities = $this->userProfilManager->getUserEntiteFutureAvailabilities($currentUser);

        // Filtrer les disponibilités pour ne garder que celles du responsable demandé
        $responsableAvailabilities = [];
        foreach ($allAvailabilities as $availability) {
            $availResponsableName = $this->userProfilManager->getResponsableName($availability);
            if ($availResponsableName === urldecode($responsableName)) {
                $responsableAvailabilities[] = $availability;
            }
        }

        if (empty($responsableAvailabilities)) {
            throw new \Exception($this->translator->trans('profil.error.no_availabilities_for_responsible'));
        }

        return [
            'user' => $currentUser,
            'responsableName' => urldecode($responsableName),
            'availabilities' => $responsableAvailabilities,
            'userMeetings' => $this->meetingManager->getUserMeetings($currentUser),
        ];
    }

    /**
     * Génère le rendu des disponibilités pour un responsable.
     */
    public function renderResponsibleAvailabilities(string $responsableName): string
    {
        $data = $this->getResponsibleAvailabilities($responsableName);

        return $this->twig->render('middle/profil/account/_availability_list.html.twig', [
            'member' => $data['user'],
            'responsableName' => $data['responsableName'],
            'availabilities' => $data['availabilities'],
            'userMeetings' => $data['userMeetings'],
        ]);
    }

    /**
     * Récupère les statistiques des événements à venir pour un utilisateur.
     *
     * @return array{upcomingEvents: int, upcomingEventsForMonth: int}
     */
    public function getUpcomingEventsStats(User $user): array
    {
        $upcomingEventsForMonth = $this->userProfilManager->getUpcomingEventsForCurrentMonth($user);
        $upcomingEventsForMonthCount = count($upcomingEventsForMonth);

        return [
            'upcomingEvents' => $this->userProfilManager->getUpcomingEventsCount($user),
            'upcomingEventsForMonth' => $upcomingEventsForMonthCount,
        ];
    }

    /**
     * Récupère les disponibilités groupées par responsable.
     *
     * @return array<string, mixed>
     */
    public function getGroupedAvailabilities(User $user): array
    {
        return $this->userProfilManager->getUserEntiteFutureAvailabilitiesGroupedByResponsable($user);
    }
}
