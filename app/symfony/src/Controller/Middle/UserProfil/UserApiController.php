<?php

namespace App\Controller\Middle\UserProfil;

use App\Manager\UserProfilManager;
use App\Service\UserProfil\AvailabilityService;
use App\Service\UserProfil\ExceptionHandler;
use App\Service\UserProfil\UserAccessValidator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur dédié aux endpoints API pour les données utilisateur.
 */
#[IsGranted('VIEW_ENTITE')]
final class UserApiController extends AbstractController
{
    public function __construct(
        private readonly UserProfilManager $userProfilManager,
        private readonly AvailabilityService $availabilityService,
        private readonly UserAccessValidator $accessValidator,
        private readonly ExceptionHandler $exceptionHandler,
    ) {
    }

    /**
     * Récupérer les activités de l'utilisateur.
     */
    #[Route('middle/api/user/{_locale}/activities', name: 'app_middle_api_user_activities', methods: ['GET'])]
    public function activities(): Response
    {
        try {
            $currentUser = $this->accessValidator->getAuthenticatedUser();

            $groupedAvailabilities = $this->availabilityService->getGroupedAvailabilities($currentUser);

            return $this->render('middle/profil/account/_activities.html.twig', [
                'member' => $currentUser,
                'groupedAvailabilities' => $groupedAvailabilities,
            ]);
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.loading_activities_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Récupérer les statistiques de l'utilisateur en JSON.
     */
    #[Route('middle/api/user/{_locale}/stats', name: 'app_middle_api_user_stats', methods: ['GET'])]
    public function userStats(): JsonResponse
    {
        try {
            $currentUser = $this->accessValidator->getAuthenticatedUser();

            $upcomingEvents = $this->userProfilManager->getUpcomingEventsCount($currentUser);
            $upcomingEventsForMonth = $this->userProfilManager->getUpcomingEventsForCurrentMonth($currentUser);

            return new JsonResponse([
                'success' => true,
                'data' => [
                    'upcomingEvents' => $upcomingEvents,
                    'upcomingEventsCount' => count($upcomingEventsForMonth),
                    'userHasEntity' => null !== $currentUser->getEntite(),
                ],
            ]);
        } catch (\Exception $e) {
            $errorData = $this->exceptionHandler->handleForJson(
                $e,
                'profil.error.loading_stats_error'
            );

            return new JsonResponse($errorData, $errorData['statusCode']);
        }
    }

    /**
     * Récupérer les paramètres utilisateur (settings).
     */
    #[Route('middle/api/user/{_locale}/settings', name: 'app_middle_api_user_settings', methods: ['GET'])]
    public function settings(): Response
    {
        try {
            $currentUser = $this->accessValidator->getAuthenticatedUser();

            return $this->render('middle/profil/account/_settings_deprecated.html.twig', [
                'member' => $currentUser,
                'message' => 'Les paramètres utilisateur ont été déplacés vers UserSettingsController',
            ]);
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.loading_settings_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Récupérer les réservations utilisateur.
     */
    #[Route('middle/api/user/{_locale}/meetings', name: 'app_middle_api_user_meetings', methods: ['GET'])]
    public function meetings(): Response
    {
        try {
            $currentUser = $this->accessValidator->getAuthenticatedUser();

            // Cette route redirige vers UserMeetingsController
            return $this->redirectToRoute('app_middle_user_meetings_api_list');
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.loading_meetings_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Récupère les disponibilités d'un responsable spécifique.
     */
    #[Route('middle/api/user/{_locale}/responsible-availabilities/{responsableName}', name: 'app_middle_api_user_responsible_availabilities', methods: ['GET'])]
    public function responsibleAvailabilities(string $responsableName): Response
    {
        try {
            $content = $this->availabilityService->renderResponsibleAvailabilities($responsableName);

            return new Response($content);
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.responsible_availabilities_error',
                'app_middle_user_profil_account'
            );
        }
    }
}
