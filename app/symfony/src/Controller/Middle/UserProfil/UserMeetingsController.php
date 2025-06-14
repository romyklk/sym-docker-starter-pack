<?php

namespace App\Controller\Middle\UserProfil;

use App\Entity\Meeting;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\MeetingType;
use App\Manager\MeetingManager;
use App\Manager\UserProfilManager;
use App\Service\UserProfil\CsrfValidationService;
use App\Service\UserProfil\ExceptionHandler;
use App\Service\UserProfil\UserAccessValidator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Contrôleur dédié à la gestion des réservations utilisateur.
 */
#[IsGranted('VIEW_ENTITE')]
final class UserMeetingsController extends AbstractController
{
    public function __construct(
        private readonly MeetingManager $meetingManager,
        private readonly UserProfilManager $userProfilManager,
        private readonly UserAccessValidator $accessValidator,
        private readonly CsrfValidationService $csrfValidator,
        private readonly ExceptionHandler $exceptionHandler,
        private readonly EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Affiche les réservations de l'utilisateur.
     */
    #[Route('middle/user/meetings/{_locale}/list/{id}', name: 'app_middle_user_meetings_list', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function userMeetings(#[MapEntity] ?User $user = null): Response
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();
        $this->accessValidator->checkMeetingsAccess($currentUser, $user);

        assert($user instanceof User);
        $this->accessValidator->checkMeetingsAccess($currentUser, $user);

        try {
            $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

            return $this->render('middle/profil/account/meetings.html.twig', [
                'member' => $currentUser,
                'userMeetings' => $userMeetings,
            ]);
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.loading_reservations_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Récupérer les réservations.
     */
    #[Route('middle/user/meetings/{_locale}/api/list', name: 'app_middle_user_meetings_api_list', methods: ['GET'])]
    public function meetingsApi(): Response
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();

        try {
            $userMeetings = $this->meetingManager->getUserMeetings($currentUser);

            return $this->render('middle/profil/account/_meetings_content.html.twig', [
                'member' => $currentUser,
                'userMeetings' => $userMeetings,
            ]);
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.loading_reservations_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Annule une réservation.
     */
    #[Route('middle/user/meetings/{_locale}/cancel/{userId}/{id}', name: 'app_middle_user_meetings_cancel', methods: ['POST'], requirements: ['userId' => '\d+', 'id' => '\d+'])]
    public function cancelMeeting(Request $request, Meeting $meeting, int $userId): Response
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();
        $this->accessValidator->checkUserAccess($currentUser, $userId, 'profil.error.cancel_reservation_unauthorized');

        // Vérifier que la réservation appartient à l'utilisateur
        if ($meeting->getMember() !== $currentUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_reservation'));
        }

        // Valider le token CSRF
        $this->csrfValidator->validateToken(
            'cancel_meeting_'.$meeting->getId(),
            $request->request->get('_token'),
            'profil.error.invalid_csrf_token'
        );

        // Vérifier si l'annulation est possible
        if (!$this->meetingManager->canCancelMeeting($meeting)) {
            $this->addFlash('danger', $this->translator->trans('profil.error.cannot_cancel_reservation'));

            return $this->redirectToRoute('app_middle_user_meetings_list', ['id' => $currentUser->getId()]);
        }

        try {
            $this->meetingManager->cancelMeeting($meeting);
            $this->addFlash('success', $this->translator->trans('profil.success.reservation_cancelled'));
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.cancel_reservation_error',
                'app_middle_user_meetings_list',
                ['id' => $currentUser->getId()]
            );
        }

        return $this->redirectToRoute('app_middle_user_profil_account');
    }

    /**
     * Affiche les détails d'une réservation.
     */
    #[Route('middle/user/meetings/{_locale}/detail/{id}', name: 'app_middle_user_meetings_detail', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function meetingDetail(Meeting $meeting): Response
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();

        // Vérifier que la réservation appartient à l'utilisateur
        if ($meeting->getMember() !== $currentUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_reservation'));
        }

        return $this->render('middle/profil/account/meeting_detail.html.twig', [
            'member' => $currentUser,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Affiche les détails d'un événement/disponibilité avec possibilité de réservation.
     */
    #[Route('middle/user/meetings/{_locale}/event/{userId}/detail/{availabilityId}', name: 'app_middle_user_meetings_event_detail', methods: ['GET', 'POST'], requirements: ['userId' => '\d+', 'availabilityId' => '\d+'])]
    #[Route('middle/user/meetings/{_locale}/event/detail/{availabilityId}', name: 'app_middle_user_meetings_event_detail_legacy', methods: ['GET', 'POST'], requirements: ['availabilityId' => '\d+'])]
    public function eventDetail(
        int $availabilityId,
        Request $request,
        ?int $userId = null,
    ): Response {
        $currentUser = $this->accessValidator->getAuthenticatedUser();

        if (null !== $userId && $userId !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans('profil.error.no_access_to_event'));
        }

        try {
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
                'available_places' => $availablePlaces,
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

                return $this->redirectToRoute('app_middle_user_meetings_event_detail', [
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
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.event_detail_error',
                'app_middle_user_profil_account'
            );
        }
    }

    /**
     * Affiche les détails d'un culte pour un membre.
     */
    #[Route('middle/user/meetings/{_locale}/worship/{worshipId}/detail', name: 'app_middle_user_meetings_worship_detail', methods: ['GET'], requirements: ['worshipId' => '\d+'])]
    public function worshipDetail(int $worshipId): Response
    {
        $currentUser = $this->accessValidator->getAuthenticatedUser();

        try {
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
        } catch (\Exception $e) {
            return $this->exceptionHandler->handleWithRedirect(
                $e,
                'profil.error.worship_detail_error',
                'app_middle_user_profil_account'
            );
        }
    }
}
