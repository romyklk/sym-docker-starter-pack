<?php

namespace App\Controller\Middle;

use App\Entity\Availability;
use App\Entity\Meeting;
use App\Entity\User;
use App\Form\AddMemberType;
use App\Form\MeetingType;
use App\Form\ProfilePasswordType;
use App\Manager\MeetingManager;
use App\Manager\UserProfilManager;
use App\Repository\MeetingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

#[Route('middle/user/profil/{_locale}', name: 'app_middle_user_profil_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
final class UserProfilController extends AbstractController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserProfilManager $userProfilManager,
        private readonly MeetingManager $meetingManager,
    ) {
        // Toutes les propriétés sont utilisées dans les méthodes de cette classe
    }

    #[Route('/account/{id}', name: 'account', methods: ['GET', 'POST'])]
    public function myAccount(#[MapEntity] ?User $user = null): Response
    {
        $currentUser = $user ?? $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        // Récupération des disponibilités de l'entité de l'utilisateur
        $availabilities = $this->userProfilManager->getUserEntiteAvailabilities($currentUser);

        $upcomingEvents = $this->userProfilManager->getUpcomingEventsCount($currentUser);

        // Récupérer les réservations de l'utilisateur
        $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

        return $this->render('middle/profil/dashboard.html.twig', [
            'member' => $currentUser,
            'availabilities' => $availabilities,
            'upcomingEvents' => $upcomingEvents,
            'userMeetings' => $userMeetings,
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

        // Vérifier que l'utilisateur demandé est l'utilisateur connecté
        if ($user->getId() !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas accès aux réservations de cet utilisateur');
        }

        try {
            // Récupérer les réservations de l'utilisateur
            $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

            // Rendre le template avec les données
            return $this->render('middle/profil/account/meetings.html.twig', [
                'member' => $currentUser,
                'userMeetings' => $userMeetings,
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, afficher un message d'erreur
            $this->addFlash('danger', 'Une erreur est survenue lors du chargement de vos réservations: '.$e->getMessage());

            // Rediriger vers le tableau de bord
            return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $user->getId()]);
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

        // Vérifier que l'utilisateur demandé est l'utilisateur connecté
        if ($userId !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas l\'autorisation d\'annuler cette réservation');
        }

        // Vérifier que la réservation appartient à l'utilisateur
        if ($meeting->getMember() !== $currentUser) {
            throw new AccessDeniedException('Vous n\'avez pas accès à cette réservation');
        }

        // Vérifier le token CSRF
        if (!$this->isCsrfTokenValid('cancel_meeting_'.$meeting->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Token CSRF invalide');

            return $this->redirectToRoute('app_middle_user_profil_meetings', ['id' => $currentUser->getId()]);
        }

        // Vérifier que la réservation peut être annulée
        if (!$this->meetingManager->canCancelMeeting($meeting)) {
            $this->addFlash('danger', 'Cette réservation ne peut pas être annulée');

            return $this->redirectToRoute('app_middle_user_profil_meetings', ['id' => $currentUser->getId()]);
        }

        // Annuler la réservation
        $this->meetingManager->cancelMeeting($meeting);

        // Ajouter un message de succès
        $this->addFlash('success', 'Votre réservation a été annulée avec succès');

        // Rediriger vers le tableau de bord principal au lieu de la page des réservations
        return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $currentUser->getId()]);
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

        return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $user?->getId() ?? $currentUser->getId()]);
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

                return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $currentUser->getId()]);
            }

            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                // Rediriger vers la page de connexion si l'utilisateur n'est pas authentifié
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

            // Rediriger vers la page de connexion en cas d'erreur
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

        if (!$user) {
            return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $currentUser->getId()]);
        }

        if ($currentUser->getId() !== $user->getId()) {
            return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $currentUser->getId()]);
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

        // Récupérer les réservations de l'utilisateur
        $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

        return $this->render('middle/profil/account/_meetings_content.html.twig', [
            'member' => $currentUser,
            'userMeetings' => $userMeetings,
        ]);
    }

    #[Route('/api/account/activities', name: 'activities')]
    public function activities(): Response
    {
        return $this->render('middle/profil/account/_activities.html.twig', [
            'member' => $this->getUser(),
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
     * Nous définissons deux routes pour la même action pour assurer la compatibilité avec les liens existants.
     */
    #[Route('/account/{userId}/eventdetail/{availabilityId}', name: 'event_detail', methods: ['GET', 'POST'])]
    #[Route('/account/eventdetail/{availabilityId}', name: 'event_detail_legacy', methods: ['GET', 'POST'])]
    public function eventDetail(
        int $availabilityId,
        Request $request,
        MeetingRepository $meetingRepository,
        ?int $userId = null,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw new AccessDeniedException('Utilisateur non authentifié');
        }

        // Si userId est fourni, vérifier qu'il correspond à l'utilisateur connecté
        if (null !== $userId && $userId !== $currentUser->getId()) {
            throw new AccessDeniedException('Vous n\'avez pas l\'autorisation de voir cet événement');
        }

        // On utilise le manager pour récupérer les données
        $availability = $this->userProfilManager->getAvailabilityDetails($currentUser, $availabilityId);

        if (!$availability) {
            throw $this->createNotFoundException('Événement non trouvé ou vous n\'avez pas les permissions nécessaires');
        }

        // Utiliser le MeetingManager pour calculer les places disponibles et réservées
        $availablePlaces = $this->meetingManager->calculateAvailablePlaces($availability);
        $reservedPlaces = $this->meetingManager->countReservedPlacesForAvailability($availability);

        // Utiliser le MeetingManager pour déterminer si le formulaire doit être affiché
        $showForm = $this->meetingManager->shouldShowReservationForm($currentUser, $availability);

        // Utiliser le MeetingManager pour obtenir le message à afficher si le formulaire est caché
        $formMessage = $this->meetingManager->getReservationFormMessage($currentUser, $availability);

        // Création du formulaire avec le nombre de places disponibles
        $meeting = new Meeting();
        $form = $this->createForm(MeetingType::class, $meeting, [
            'available_places' => $availablePlaces,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'reservation_meeting_form',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Associer les informations de base
            $meeting->setEntite($currentUser->getEntite());
            $meeting->setMember($currentUser);

            // Associer cette réservation à l'événement (Availability)
            $meeting->addAvailability($availability);

            // Créer la réservation
            $this->meetingManager->create($meeting);

            return $this->redirectToRoute('app_middle_user_profil_event_detail', [
                'userId' => $currentUser->getId(),
                'availabilityId' => $availabilityId,
            ]);
        }

        // On affiche les détails
        // Récupérer le nombre maximum de places pour l'affichage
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
        ]);
    }
}
