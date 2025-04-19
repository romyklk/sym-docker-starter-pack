<?php

namespace App\Controller\Middle;

use App\Entity\Entite;
use App\Entity\User;
use App\Manager\MeetingManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('middle/meeting', name: 'app_middle_meeting_')]
#[IsGranted('VIEW_ENTITE')]
final class MeetingController extends AbstractController
{
    public function __construct(
        private readonly MeetingManager $meetingManager,
    ) {
    }

    #[Route(name: 'index', methods: ['GET'])]
    public function index(Request $request): Response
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
}
