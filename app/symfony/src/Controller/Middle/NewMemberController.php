<?php

namespace App\Controller\Middle;

use App\Entity\NewMember;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\NewMemberType;
use App\Manager\NewMemberManager;
use App\Security\Voter\AccessVoter;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('middle/new-member', name: 'app_middle_new-member_')]
#[IsGranted('VIEW_ENTITE')]
final class NewMemberController extends AbstractController
{
    public function __construct(
        private readonly NewMemberManager $newMemberManager,
    ) {
    }

    #[Route('/list/{id}/worship', name: 'list', methods: ['GET', 'POST'])]
    public function list(Request $request, Worship $worship, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_new-member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $newMembers = $this->newMemberManager->getByWorship($worship);

        $newMember = new NewMember();
        $newMember->setWorship($worship);
        $newMember->setCreatedBy($currentUser);
        $form = $this->createForm(NewMemberType::class, $newMember);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->newMemberManager->create($newMember);

            return $this->redirectToRoute('app_middle_new-member_list', ['id' => $worship->getId()]);
        }

        return $this->render('middle/new-member/list.html.twig', [
            'newMembers' => $newMembers,
            'form' => $form,
            'worship' => $worship,
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, NewMember $newMember, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_new-member_list');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(NewMemberType::class, $newMember);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->newMemberManager->update($newMember);

            return $this->redirectToRoute('app_middle_new-member_list', ['id' => $newMember->getWorship()->getId()]);
        }

        return $this->render('middle/new-member/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/new-member/{id}/details', name: 'details', methods: ['GET'])]
    public function details(
        AccessVoter $accessVoter,
        #[MapEntity] NewMember $newMember,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/new-member/details.html.twig', [
            'newMember' => $newMember,
        ]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['GET'])]
    public function delete(#[MapEntity] NewMember $newMember, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $this->newMemberManager->delete($newMember);

        return $this->redirectToRoute('app_middle_new-member_list', ['id' => $newMember->getWorship()->getId()]);
    }
}
