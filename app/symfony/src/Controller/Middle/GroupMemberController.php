<?php

namespace App\Controller\Middle;

use App\Entity\GroupMember;
use App\Entity\User;
use App\Form\GroupMemberType;
use App\Manager\GroupMemberManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/group-member', name: 'app_middle_group-member_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberController extends AbstractController
{
    public function __construct(public GroupMemberManager $groupMemberManager)
    {
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $groupMember = new GroupMember();
        $form = $this->createForm(GroupMemberType::class, $groupMember);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupMember->setEntite($currentUser->getEntite());
            $this->groupMemberManager->create($groupMember);

            return $this->redirectToRoute('app_middle_group-member_list');
        }

        return $this->render('middle/group-member/list.html.twig', [
            'groupMembers' => $this->groupMemberManager->listGroupByEntite($currentUser->getEntite()),
            'form' => $form,
        ]);
    }

    #[Route('/edit/{id}', name: 'edit')]
    public function edit(GroupMember $groupMember, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(GroupMemberType::class, $groupMember);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->groupMemberManager->create($groupMember);

            return $this->redirectToRoute('app_middle_group-member_list');
        }

        return $this->render('middle/group-member/edit.html.twig', [
            'groupMember' => $groupMember,
            'form' => $form,
        ]);
    }

    #[Route('/delete/{id}', name: 'delete')]
    public function delete(GroupMember $groupMember): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $this->groupMemberManager->delete($groupMember);

        return $this->redirectToRoute('app_middle_group-member_list');
    }
}
