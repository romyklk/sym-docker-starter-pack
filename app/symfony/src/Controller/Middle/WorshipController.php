<?php

namespace App\Controller\Middle;

use App\Entity\Invite;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\InviteType;
use App\Form\WorshipType;
use App\Manager\InviteManager;
use App\Manager\WorshipManager;
use App\Security\Voter\AccessVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('middle/worship', name: 'app_middle_worship_')]
#[IsGranted('VIEW_ENTITE')]
final class WorshipController extends AbstractController
{
    public function __construct(
        private readonly WorshipManager $worshipManager,
        private readonly InviteManager $inviteManager,
    ) {
    }

    #[Route(name: 'index', methods: ['GET'])]
    public function index(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $result = $this->worshipManager->getFilteredAndPaginatedWorships($request);

        return $this->render('middle/worship/index.html.twig', $result);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $worship = new Worship();
        $worship->setEstimatedMembers(0);

        $form = $this->createForm(WorshipType::class, $worship, [
            'creation_mode' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'worship_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->worshipManager->create($worship);

            return $this->redirectToRoute('app_middle_worship_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/worship/new.html.twig', [
            'worship' => $worship,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(WorshipType::class, $worship, [
            'creation_mode' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'worship_form',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->worshipManager->update($worship);

            return $this->redirectToRoute('app_middle_worship_index', [], Response::HTTP_SEE_OTHER);
        }

        $invite = new Invite();
        $invite->setWorship($worship);
        $invite->setCreatedBy($currentUser);
        $formInvite = $this->createForm(InviteType::class, $invite);
        $formInvite->handleRequest($request);

        if ($formInvite->isSubmitted() && $formInvite->isValid()) {
            $this->inviteManager->create($invite);

            return $this->redirectToRoute('app_middle_worship_edit', ['id' => $invite->getWorship()->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/worship/edit.html.twig', [
            'worship' => $worship,
            'form' => $form,
            'formInvite' => $formInvite,
        ]);
    }

    #[Route('/{id}/invite', name: 'invite_delete', methods: ['GET', 'POST'])]
    public function invite_delete(Request $request, Invite $invite, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $this->inviteManager->delete($invite);

        return $this->redirectToRoute(
            'app_middle_worship_edit',
            [
                'id' => $invite->getWorship()->getId(),
            ],
            Response::HTTP_SEE_OTHER
        );
    }

    #[Route('/{id}/update-participants', name: 'update_participants', methods: ['POST'])]
    public function updateParticipants(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $data = json_decode($request->getContent(), true);
        $participants = isset($data['participants']) ? (int) $data['participants'] : null;

        $success = $this->worshipManager->updateParticipants($worship, $participants, $currentUser);

        return $this->json([
            'success' => $success,
            'redirect' => $this->generateUrl('app_middle_worship_index'),
        ]);
    }
}
