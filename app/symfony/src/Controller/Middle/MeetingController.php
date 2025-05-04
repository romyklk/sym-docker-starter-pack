<?php

namespace App\Controller\Middle;

use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Form\MeetingType;
use App\Manager\MeetingManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/meeting', name: 'app_middle_meeting_')]
#[IsGranted('VIEW_ENTITE')]
final class MeetingController extends AbstractController
{
    public function __construct(
        private readonly MeetingManager $meetingManager,
        private readonly TranslatorInterface $translator,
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

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $meeting = new Meeting();
        $meeting->setEntite($userEntity);

        $form = $this->createForm(MeetingType::class, $meeting);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->meetingManager->create($meeting);

            return $this->redirectToRoute('app_middle_meeting_index');
        }

        return $this->render('middle/meeting/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'app.meeting.new',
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

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Meeting $meeting): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite || $meeting->getEntite() !== $userEntity) {
            return $this->redirectToRoute('app_middle_meeting_index');
        }

        $form = $this->createForm(MeetingType::class, $meeting);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->meetingManager->edit($meeting);

            return $this->redirectToRoute('app_middle_meeting_view', ['id' => $meeting->getId()]);
        }

        return $this->render('middle/meeting/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'app.meeting.edit',
            'meeting' => $meeting,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['GET'])]
    public function delete(Meeting $meeting): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_user_dashboard');
        }

        $userEntity = $currentUser->getEntite();
        if (!$userEntity instanceof Entite || $meeting->getEntite() !== $userEntity) {
            return $this->redirectToRoute('app_middle_meeting_index');
        }

        $this->meetingManager->delete($meeting);

        return $this->redirectToRoute('app_middle_meeting_index');
    }
}
