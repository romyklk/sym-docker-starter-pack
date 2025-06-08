<?php

namespace App\Controller\Middle;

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
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\IsGranted;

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
    ) {
    }

    #[Route('/account', name: 'account', methods: ['GET', 'POST'])]
    public function myAccount(): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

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
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        if ($user->getId() !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas accès aux réservations de cet utilisateur');
        }

        try {
            $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

            return $this->render('middle/profil/account/meetings.html.twig', [
                'member' => $currentUser,
                'userMeetings' => $userMeetings,
            ]);
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Une erreur est survenue lors du chargement de vos réservations: '.$e->getMessage());

            return $this->redirectToRoute('app_middle_user_profil_account');
        }
    }

    /**
     * Annule une réservation.
     */
    #[Route('/account/{userId}/meeting/{id}/cancel', name: 'cancel_meeting', methods: ['POST'])]
    public function cancelMeeting(Request $request, Meeting $meeting, int $userId): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        if ($userId !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas l\'autorisation d\'annuler cette réservation');
        }

        if ($meeting->getMember() !== $currentUser) {
            throw new AccessDeniedException('Vous n\'avez pas accès à cette réservation');
        }

        if (!$this->isCsrfTokenValid('cancel_meeting_'.$meeting->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token CSRF invalide');

            return $this->redirectToRoute('app_middle_user_profil_meetings', ['id' => $currentUser->getId()]);
        }

        if (!$this->meetingManager->canCancelMeeting($meeting)) {
            $this->addFlash('danger', 'Cette réservation ne peut pas être annulée');

            return $this->redirectToRoute('app_middle_user_profil_meetings', ['id' => $currentUser->getId()]);
        }

        $this->meetingManager->cancelMeeting($meeting);

        $this->addFlash('success', 'Votre réservation a été annulée avec succès');

        return $this->redirectToRoute('app_middle_user_profil_account');
    }

    #[Route('/account/{id}/change-password', name: 'change_password', methods: ['POST'])]
    public function changePassword(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $form = $this->createForm(ProfilePasswordType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'change_user_password',
        ]);

        $form->handleRequest($request);

        try {
            if ($form->isSubmitted() && $form->isValid()) {
                $currentUser = $this->getUser();
                if (!$currentUser instanceof User) {
                    throw new AccessDeniedException('Utilisateur non connecté');
                }
                $user = $user ?? $currentUser;

                $newPassword = $form->get('newPassword')->getData();
                $hashedPassword = $this->passwordHasher->hashPassword($user, $newPassword);
                $user->setPassword($hashedPassword);

                $this->entityManager->flush();
                $this->addFlash('success', 'Mot de passe mis à jour avec succès');
            } elseif ($form->isSubmitted()) {
                $errors = [];
                foreach ($form->getErrors(true) as $error) {
                    $errors[] = $error->getMessage();
                    $this->addFlash('error', $error->getMessage());
                }
            }
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du mot de passe');
        }

        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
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
                $currentUser = $this->getUser();
                if (!$currentUser instanceof User) {
                    throw new AccessDeniedException('Utilisateur non authentifié');
                }

                return $this->redirectToRoute('app_middle_user_profil_account');
            }

            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_login');
            }

            $this->entityManager->remove($user);
            $this->entityManager->flush();
            @$session = $request->getSession();

            $session->invalidate();
            $this->container->get('security.token_storage')->setToken(null);

            return $this->redirectToRoute('app_login');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors de la suppression du compte');

            return $this->redirectToRoute('app_login');
        }
    }

    #[Route('/account/{id}/edit', name: 'edit_account', methods: ['POST'])]
    public function editAccount(
        Request $request,
        #[MapEntity] ?User $user = null,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        $form = $this->createForm(AddMemberType::class, $user, [
            'show_picture_field' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'edit_user_profile',
        ]);

        $form->handleRequest($request);
        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                $errors = [];
                foreach ($form->getErrors(true) as $error) {
                    $errors[] = $error->getMessage();
                    $this->addFlash('error', $error->getMessage());
                }
            } else {
                try {
                    $user->setPictureFile(null);

                    $this->entityManager->persist($user);
                    $this->entityManager->flush();
                    $this->addFlash('success', 'Votre profil a été mis à jour avec succès');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Une erreur est survenue lors de la mise à jour du profil: '.$e->getMessage());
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
                throw new \Exception('Utilisateur non trouvé');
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

            $this->addFlash('success', 'Photo de profil mise à jour avec succès');
            $imageUrl = $this->userProfilManager->getProfilePictureUrl($request, $user);

            return new JsonResponse([
                'success' => true,
                'imageUrl' => $imageUrl,
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue: '.$e->getMessage());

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
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

        return $this->render('middle/profil/account/_meetings_content.html.twig', [
            'member' => $currentUser,
            'userMeetings' => $userMeetings,
        ]);
    }

    #[Route('/api/account/activities', name: 'activities')]
    public function activities(): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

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
        $user = $this->getUser();
        $passwordForm = $this->createForm(ProfilePasswordType::class, null, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'change_user_password',
        ]);

        $editForm = $this->createForm(AddMemberType::class, $user, [
            'show_picture_field' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'edit_user_profile',
        ]);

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
     * J'ai choisi de définir deux routes pour la même action pour assurer la compatibilité avec les liens existants.Simplifier les URLs générées par des composants externes comme FullCalendar.
     */
    #[Route('/account/{userId}/eventdetail/{availabilityId}', name: 'event_detail', methods: ['GET', 'POST'])]
    #[Route('/account/eventdetail/{availabilityId}', name: 'event_detail_legacy', methods: ['GET', 'POST'])]
    public function eventDetail(
        int $availabilityId,
        Request $request,
        ?int $userId = null,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        if (null !== $userId && $userId !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas l\'autorisation de voir cet événement');
        }

        $availability = $this->userProfilManager->getAvailabilityDetails($currentUser, $availabilityId);

        if (!$availability) {
            throw $this->createNotFoundException('Événement non trouvé ou vous n\'avez pas les permissions nécessaires');
        }

        $availablePlaces = $this->meetingManager->calculateAvailablePlaces($availability);
        $reservedPlaces = $this->meetingManager->countReservedPlacesForAvailability($availability);

        $showForm = $this->meetingManager->shouldShowReservationForm($currentUser, $availability);
        $formMessage = $this->meetingManager->getReservationFormMessage($currentUser, $availability);
        $userMeeting = $this->meetingManager->getUserMeetingForAvailability($currentUser, $availability);
        $meeting = new Meeting();

        $meeting = $this->meetingManager->initializeMeetingFromUser($meeting, $currentUser);

        $form = $this->createForm(MeetingType::class, $meeting, [
            'available_places' => $availablePlaces,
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
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        // Récupérer le culte
        $worship = $this->entityManager->getRepository(Worship::class)->find($worshipId);

        if (!$worship) {
            throw $this->createNotFoundException('Le culte demandé n\'existe pas');
        }

        // Vérifier que le culte appartient à l'entité de l'utilisateur
        if ($worship->getEntity() !== $currentUser->getEntite()) {
            throw new AccessDeniedException('Vous n\'avez pas accès à ce culte');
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
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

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
            throw $this->createNotFoundException('Aucune disponibilité trouvée pour ce responsable');
        }

        return $this->render('middle/profil/account/_availability_list.html.twig', [
            'member' => $currentUser,
            'responsableName' => urldecode($responsableName),
            'availabilities' => $responsableAvailabilities,
        ]);
    }
}
