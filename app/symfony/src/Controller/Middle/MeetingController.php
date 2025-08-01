<?php

namespace App\Controller\Middle;

use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Manager\MeetingManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/meeting/{_locale}', name: 'app_middle_meeting_')]
#[IsGranted('VIEW_ENTITE')]
final class MeetingController extends AbstractController
{
    public function __construct(
        private readonly MeetingManager $meetingManager,
        private readonly TranslatorInterface $translator,
        private readonly PaginatorInterface $paginator,
    ) {
    }

    #[Route(name: 'index', methods: ['GET'])]
    public function index(): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        return $this->render('middle/meeting/index.html.twig', [
            'meetings' => $this->meetingManager->getMeeting($userEntity),
        ]);
    }

    #[Route('/list', name: 'list', methods: ['GET'])]
    public function list(
        #[MapQueryParameter('status')] ?string $status = 'all',
        #[MapQueryParameter('page')] int $page = 1,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }
        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $queryBuilder = $this->meetingManager->getMeetingsFilteredQueryBuilder($userEntity, $status);

        $pagination = $this->paginator->paginate(
            $queryBuilder,
            $page,
            30,
            [
                'defaultSortFieldName' => 'meeting.createdAt',
                'defaultSortDirection' => 'DESC',
            ]
        );

        return $this->render('middle/meeting/list.html.twig', [
            'meetings' => $pagination,
            'currentFilter' => $status,
        ]);
    }

    #[Route('/{id}/view', name: 'view', methods: ['GET'])]
    public function view(Meeting $meeting): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite || $meeting->getEntite() !== $userEntity) {
            return $this->redirectToRoute('app_middle_meeting_index');
        }

        return $this->render('middle/meeting/view.html.twig', [
            'meeting' => $meeting,
            'translator' => $this->translator,
        ]);
    }

    #[Route('/{id}/archive', name: 'archive', methods: ['POST'])]
    public function archive(Meeting $meeting, Request $request): Response
    {
        $csrfToken = $request->request->get('archive_token');
        if (null !== $csrfToken) {
            $this->isCsrfTokenValid('archive_meeting_'.$meeting->getId(), $csrfToken);
        }

        $this->meetingManager->archiveMeeting(
            meeting: $meeting,
            csrfToken: $csrfToken,
            tokenId: 'archive_meeting_'.$meeting->getId()
        );

        return $this->redirectToRoute('app_middle_meeting_view', ['id' => $meeting->getId()]);
    }

    #[Route('/{id}/update-status', name: 'update_status', methods: ['POST'])]
    public function updateStatus(Meeting $meeting, Request $request): Response
    {
        $csrfToken = $request->request->get('status_token');
        if (null !== $csrfToken) {
            $this->isCsrfTokenValid('update_status_meeting_'.$meeting->getId(), $csrfToken);
        }

        $statusValue = $request->request->get('status');

        $this->meetingManager->updateMeetingStatus(
            meeting: $meeting,
            statusValue: $statusValue,
            csrfToken: $csrfToken,
            tokenId: 'update_status_meeting_'.$meeting->getId()
        );

        return $this->redirectToRoute('app_middle_meeting_view', ['id' => $meeting->getId()]);
    }
}
