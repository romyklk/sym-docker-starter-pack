<?php

namespace App\Controller\Middle;

use App\Entity\GroupMember;
use App\Entity\GroupMemberList;
use App\Entity\User;
use App\Form\GroupMemberListType;
use App\Manager\GroupMemberListManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/group-member-list', name: 'app_middle_group-member-list_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberListController extends AbstractController
{
    public function __construct(public GroupMemberListManager $groupMemberListManager)
    {
    }

    #[Route('/list/{id}/group', name: 'list')]
    public function list(GroupMember $groupMember, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $groupMemberList = new GroupMemberList();
        $form = $this->createForm(GroupMemberListType::class, $groupMemberList);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupMemberList->setGroupe($groupMember);
            $this->groupMemberListManager->addUserToGroup($groupMemberList);

            return $this->redirectToRoute('app_middle_group-member-list_list', ['id' => $groupMember->getId()]);
        }

        return $this->render('middle/group-member-list/list.html.twig', [
            'groupMemberLists' => $this->groupMemberListManager->listByGroup($groupMember),
            'groupMember' => $groupMember,
            'form' => $form,
        ]);
    }

    #[Route('/delete/{id}', name: 'delete')]
    public function delete(GroupMemberList $groupMemberList): Response
    {
        $this->groupMemberListManager->delete($groupMemberList);

        return $this->redirectToRoute('app_middle_group-member-list_list', ['id' => $groupMemberList->getGroupe()->getId()]);
    }
}
