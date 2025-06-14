<?php

namespace App\Controller\Middle\UserProfil;

use App\Entity\Meeting;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\AddMemberType;
use App\Form\MeetingType;
use App\Form\ProfilePasswordType;
use App\Manager\MeetingManager;
use App\Manager\UserProfilManager;
use App\Repository\WorshipRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/user/profil/{_locale}', name: 'app_middle_user_profil_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
#[IsGranted('VIEW_ENTITE')]
final class UserProfilController extends AbstractController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserProfilManager $userProfilManager,
        private readonly MeetingManager $meetingManager,
        private readonly WorshipRepository $worshipRepository,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Récupère l'utilisateur authentifié et vérifie qu'il s'agit bien d'une instance User.
     *
     * @throws AccessDeniedException
     */
    private function getAuthenticatedUser(): User
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_authenticated'));
        }

        return $currentUser;
    }

    /**
     * Vérifie que l'utilisateur connecté a le droit d'accéder aux données d'un autre utilisateur.
     *
     * @throws AccessDeniedException
     */
    private function checkUserAccess(User $currentUser, int $userId, string $errorMessage): void
    {
        if ($userId !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans($errorMessage));
        }
    }

    /**
     * Vérifie que l'utilisateur connecté a le droit d'accéder aux données d'un autre utilisateur via l'entité User.
     *
     * @throws AccessDeniedException
     */
    private function checkUserEntityAccess(User $currentUser, User $targetUser, string $errorMessage): void
    {
        if ($targetUser->getId() !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans($errorMessage));
        }
    }

    /**
     * Crée un formulaire de changement de mot de passe avec la configuration commune.
     */
    private function createPasswordForm(): FormInterface
    {
        return $this->createForm(ProfilePasswordType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'change_user_password',
        ]);
    }

    /**
     * Crée un formulaire d'édition de profil avec la configuration commune.
     */
    private function createProfileEditForm(User $user): FormInterface
    {
        return $this->createForm(AddMemberType::class, $user, [
            'show_picture_field' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'edit_user_profile',
        ]);
    }

    /**
     * Valide un token CSRF et gère l'erreur de manière centralisée.
     *
     * @throws AccessDeniedException Si le token CSRF est invalide
     */
    private function validateCsrfToken(string $tokenId, string $tokenValue, string $errorMessage): void
    {
        if (!$this->isCsrfTokenValid($tokenId, $tokenValue)) {
            throw new AccessDeniedException($this->translator->trans($errorMessage));
        }
    }

    /**
     * Gère les erreurs de formulaire de manière centralisée.
     */
    private function handleFormErrors(FormInterface $form): void
    {
        foreach ($form->getErrors(true) as $error) {
            $this->addFlash('error', $error->getMessage());
        }
    }

    /**
     * Gère les exceptions de manière centralisée avec logging et messages utilisateur appropriés.
     */
    private function handleException(\Exception $e, string $userFriendlyMessage, string $redirectRoute = 'app_middle_user_profil_account'): Response
    {
        $this->addFlash('error', $this->translator->trans($userFriendlyMessage));

        return $this->redirectToRoute($redirectRoute);
    }

    /**
     * Gère les erreurs sans redirection pour les cas de gestion d'erreurs internes.
     */
    private function handleError(\Exception $e, string $userFriendlyMessage): void
    {
        $this->addFlash('error', $this->translator->trans($userFriendlyMessage).': '.$e->getMessage());
    }

    #[Route('/account', name: 'account', methods: ['GET', 'POST'])]
    public function myAccount(): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        // Récupération des disponibilités de l'entité de l'utilisateur
        $availabilities = $this->userProfilManager->getUserEntiteAvailabilities($currentUser);

        $upcomingEvents = $this->userProfilManager->getUpcomingEventsCount($currentUser);
        $upcomingEventsForMonth = $this->userProfilManager->getUpcomingEventsForCurrentMonth($currentUser);

        // Récupérer les réservations de l'utilisateur
        $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

        // Récupérer les cultes de l'entité de l'utilisateur
        $worships = $this->worshipRepository->findWorshipsByUserEntity($currentUser);

        return $this->render('middle/profil/dashboard.html.twig', [
            'member' => $currentUser,
            'availabilities' => $availabilities,
            'upcomingEvents' => $upcomingEvents,
            'upcomingEventsForMonth' => $upcomingEventsForMonth,
            'userMeetings' => $userMeetings,
            'worships' => $worships,
        ]);
    }

    /**
     * Affiche les réservations de l'utilisateur.
     */
    #[Route('/account/{id}/meetings', name: 'meetings', methods: ['GET'])]
    public function userMeetings(#[MapEntity] ?User $user = null): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        $this->checkUserEntityAccess($currentUser, $user, 'profil.error.no_access_to_reservations');

        try {
            $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

            return $this->render('middle/profil/account/meetings.html.twig', [
                'member' => $currentUser,
                'userMeetings' => $userMeetings,
            ]);
        } catch (\Exception $e) {
            return $this->handleException($e, 'profil.error.loading_reservations_error');
        }
    }

    /**
     * Annule une réservation.
     */
    #[Route('/account/{userId}/meeting/{id}/cancel', name: 'cancel_meeting', methods: ['POST'])]
    public function cancelMeeting(Request $request, Meeting $meeting, int $userId): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        $this->checkUserAccess($currentUser, $userId, 'profil.error.cancel_reservation_unauthorized');

        if ($meeting->getMember() !== $currentUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_reservation'));
        }

        $this->validateCsrfToken('cancel_meeting_'.$meeting->getId(), $request->request->get('_token'), 'profil.error.invalid_csrf_token');

        if (!$this->meetingManager->canCancelMeeting($meeting)) {
            $this->addFlash('danger', $this->translator->trans('profil.error.cannot_cancel_reservation'));

            return $this->redirectToRoute('app_middle_user_profil_meetings', ['id' => $currentUser->getId()]);
        }

        $this->meetingManager->cancelMeeting($meeting);

        $this->addFlash('success', $this->translator->trans('profil.success.reservation_cancelled'));

        return $this->redirectToRoute('app_middle_user_profil_account');
    }

    #[Route('/account/{id}/change-password', name: 'change_password', methods: ['POST'])]
    public function changePassword(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $form = $this->createPasswordForm();

        $form->handleRequest($request);

        try {
            if ($form->isSubmitted() && $form->isValid()) {
                $currentUser = $this->getAuthenticatedUser();
                $user = $user ?? $currentUser;

                $newPassword = $form->get('newPassword')->getData();
                $hashedPassword = $this->passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);

                $this->entityManager->flush();
                $this->addFlash('success', $this->translator->trans('profil.success.password_updated'));
            } elseif ($form->isSubmitted()) {
                $this->handleFormErrors($form);
            }
        } catch (\Exception $e) {
            return $this->handleException($e, 'profil.error.password_update_error');
        }

        return $this->redirectToRoute('app_middle_user_profil_account');
    }

    #[Route('/account/{id}/delete', name: 'delete_account', methods: ['POST'])]
    public function deleteAccount(
        #[MapEntity] ?User $user,
        Request $request,
    ): Response {
        try {
            if (!$user) {
                return $this->redirectToRoute('app_middle_user_profil_account');
            }

            $currentUser = $this->getAuthenticatedUser();

            // Vérifier que l'utilisateur ne peut supprimer que son propre compte
            $this->checkUserEntityAccess($currentUser, $user, 'profil.error.unauthorized_account_deletion');

            $this->entityManager->remove($user);
            $this->entityManager->flush();
            @$session = $request->getSession();

            $session->invalidate();
            $this->container->get('security.token_storage')->setToken(null);

            return $this->redirectToRoute('app_login');
        } catch (\Exception $e) {
            return $this->handleException($e, 'profil.error.account_deletion_error', 'app_login');
        }
    }

    #[Route('/account/{id}/edit', name: 'edit_account', methods: ['POST'])]
    public function editAccount(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $currentUser = $this->getAuthenticatedUser();

        // Vérifier que l'utilisateur ne peut modifier que son propre profil
        $this->checkUserEntityAccess($currentUser, $user, 'profil.error.unauthorized_profile_edit');

        $form = $this->createProfileEditForm($user);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                $this->handleFormErrors($form);
            } else {
                try {
                    $user->setPictureFile(null);

                    $this->entityManager->persist($user);
                    $this->entityManager->flush();
                    $this->addFlash('success', $this->translator->trans('profil.success.profile_updated'));
                } catch (\Exception $e) {
                    $this->handleError($e, 'profil.error.profile_update_error');
                }
            }
        }

        return $this->redirectToRoute('app_middle_user_profil_account', [
            'id' => $user->getId(),
        ]);
    }

    #[Route('/account/{id}/upload-picture', name: 'upload_picture', methods: ['POST'])]
    public function uploadPicture(
        Request $request,
        #[MapEntity] ?User $user,
    ): JsonResponse {
        try {
            if (!$user) {
                throw new \Exception($this->translator->trans('profil.error.user_not_found'));
            }

            try {
                $this->userProfilManager->checkUserAuthorizationForPictureUpload($user);
            } catch (AccessDeniedException $e) {
                $this->addFlash('error', $e->getMessage());
                throw $e;
            }

            try {
                $this->userProfilManager->uploadProfilePicture($user, $request->files->get('pictureFile'));
            } catch (\Exception $e) {
                $this->addFlash('error', $e->getMessage());
                throw $e;
            }

            $this->addFlash('success', $this->translator->trans('profil.success.picture_updated'));
            $imageUrl = $this->userProfilManager->getProfilePictureUrl($request, $user);

            return new JsonResponse([
                'success' => true,
                'imageUrl' => $imageUrl,
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', $this->translator->trans('profil.error.general_error').': '.$e->getMessage());

            return new JsonResponse([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Route API pour l'onglet "Mes réservations" dans le tableau de bord.
     */
    #[Route('/api/account/meetings', name: 'meetings_api')]
    public function meetingsApi(): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

        return $this->render('middle/profil/account/_meetings_content.html.twig', [
            'member' => $currentUser,
            'userMeetings' => $userMeetings,
        ]);
    }

    #[Route('/api/account/activities', name: 'activities')]
    public function activities(): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        // Récupérer les disponibilités futures groupées par responsable (optimisé)
        $groupedAvailabilities = $this->userProfilManager->getUserEntiteFutureAvailabilitiesGroupedByResponsable($currentUser);

        return $this->render('middle/profil/account/_activities.html.twig', [
            'member' => $currentUser,
            'groupedAvailabilities' => $groupedAvailabilities,
        ]);
    }

    #[Route('/api/account/settings', name: 'settings')]
    public function settings(): Response
    {
        $user = $this->getAuthenticatedUser();
        $passwordForm = $this->createPasswordForm();
        $editForm = $this->createProfileEditForm($user);

        return $this->render('middle/profil/account/_settings.html.twig', [
            'member' => $user,
            'passwordForm' => $passwordForm,
            'editForm' => $editForm,
        ]);
    }

    /**
     * Affiche les détails d'une disponibilité.
     */
    /**
     * Route pour les détails d'un événement.
     */
    #[Route('/account/{userId}/eventdetail/{availabilityId}', name: 'event_detail', methods: ['GET', 'POST'])]
    #[Route('/account/eventdetail/{availabilityId}', name: 'event_detail_legacy', methods: ['GET', 'POST'])]
    public function eventDetail(
        int $availabilityId,
        Request $request,
        ?int $userId = null,
    ): Response {
        $currentUser = $this->getAuthenticatedUser();

        if (null !== $userId && $userId !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_event'));
        }

        $availability = $this->userProfilManager->getAvailabilityDetails($currentUser, $availabilityId);

        if (!$availability) {
            throw $this->createNotFoundException($this->translator->trans('profil.error.event_not_found'));
        }

        $availablePlaces = $this->meetingManager->calculateAvailablePlaces($availability);
        $reservedPlaces = $this->meetingManager->countReservedPlacesForAvailability($availability);

        $showForm = $this->meetingManager->shouldShowReservationForm($currentUser, $availability);
        $formMessage = $this->meetingManager->getReservationFormMessage($currentUser, $availability);
        $userMeeting = $this->meetingManager->getUserMeetingForAvailability($currentUser, $availability);
        $meeting = new Meeting();

        $meeting = $this->meetingManager->initializeMeetingFromUser($meeting, $currentUser);

        $form = $this->createForm(MeetingType::class, $meeting, [
            'available_places' => 1, // Toujours 1 dans le nouveau système simplifié
            'show_number_of_people' => false,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'reservation_meeting_form',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $meeting->setEntite($currentUser->getEntite());
            $meeting->setMember($currentUser);
            $meeting->addAvailability($availability);

            $this->meetingManager->create($meeting);

            return $this->redirectToRoute('app_middle_user_profil_event_detail', [
                'userId' => $currentUser->getId(),
                'availabilityId' => $availabilityId,
            ]);
        }

        $maxPlaces = $availability->getMaxMeeting();

        return $this->render('middle/profil/account/_event_detail.html.twig', [
            'user' => $currentUser,
            'availability' => $availability,
            'form' => $form->createView(),
            'showForm' => $showForm,
            'formMessage' => $formMessage,
            'reservedPlaces' => $reservedPlaces,
            'availablePlaces' => $availablePlaces,
            'maxPlaces' => $maxPlaces,
            'isFullyBooked' => (0 === $availablePlaces && null !== $maxPlaces),
            'userMeeting' => $userMeeting,
        ]);
    }

    /**
     * Affiche les détails d'un culte pour un membre.
     */
    #[Route('/account/worshipdetail/{worshipId}', name: 'worship_detail', methods: ['GET'])]
    public function worshipDetail(int $worshipId): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        // Récupérer le culte
        $worship = $this->entityManager->getRepository(Worship::class)->find($worshipId);

        if (!$worship) {
            throw $this->createNotFoundException($this->translator->trans('profil.error.worship_not_found'));
        }

        // Vérifier que le culte appartient à l'entité de l'utilisateur
        if ($worship->getEntity() !== $currentUser->getEntite()) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_worship'));
        }

        return $this->render('middle/profil/account/worship_detail.html.twig', [
            'worship' => $worship,
            'member' => $currentUser,
        ]);
    }

    /**
     * Récupère les disponibilités d'un responsable spécifique.
     */
    #[Route('/account/responsible-availabilities/{responsableName}', name: 'responsible_availabilities', methods: ['GET'])]
    public function responsibleAvailabilities(string $responsableName): Response
    {
        $currentUser = $this->getAuthenticatedUser();

        // Récupérer toutes les disponibilités futures de l'entité
        $allAvailabilities = $this->userProfilManager->getUserEntiteFutureAvailabilities($currentUser);

        // Filtrer les disponibilités pour ne garder que celles du responsable demandé ET qui sont disponibles
        $responsableAvailabilities = [];
        foreach ($allAvailabilities as $availability) {
            $availResponsableName = $this->userProfilManager->getResponsableName($availability);
            if ($availResponsableName === urldecode($responsableName)) {
                // Dans le nouveau système : vérifier que le créneau est libre (pas de rendez-vous actif)
                if ($this->meetingManager->isSlotAvailable($availability)) {
                    $responsableAvailabilities[] = $availability;
                }
            }
        }

        if (empty($responsableAvailabilities)) {
            throw $this->createNotFoundException($this->translator->trans('profil.error.no_availabilities_for_responsible'));
        }

        return $this->render('middle/profil/account/_availability_list.html.twig', [
            'member' => $currentUser,
            'responsableName' => urldecode($responsableName),
            'availabilities' => $responsableAvailabilities,
            'userMeetingsIndex' => $this->meetingManager->getUserMeetingsIndexedByAvailabilityId($currentUser),
        ]);
    }
}
