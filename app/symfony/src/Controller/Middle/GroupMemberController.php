<?php

namespace App\Controller\Middle;

use App\Entity\GroupMember;
use App\Entity\User;
use App\Form\GroupMemberType;
use App\Manager\GroupMemberManager;
use App\Security\Voter\AccessVoter;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/group-member', name: 'app_middle_group-member_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberController extends AbstractController
{
    public function __construct(
        public GroupMemberManager $groupMemberManager,
        private PaginatorInterface $paginator,
    ) {
    }

    private function getAccessLevel(AccessVoter $accessVoter): string
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('Utilisateur invalide.');
        }

        return match (true) {
            $accessVoter->canViewMember($currentUser) => 'member',
            $accessVoter->canViewMiddle($currentUser) => 'middle',
            $accessVoter->canViewLeadership($currentUser) => 'leadership',
            default => '',
        };
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $query = $this->groupMemberManager->listGroupByEntite($currentUser->getEntite());
        $pagination = $this->paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        return $this->render('middle/group-member/group.html.twig', [
            'groupMembers' => $pagination,
        ]);
    }

    #[Route('/create', name: 'create', methods: ['GET', 'POST'])]
    public function create(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $groupMember = new GroupMember();
        $form = $this->createForm(GroupMemberType::class, $groupMember, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'group_member_form',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupMember->setEntite($currentUser->getEntite());
            $this->groupMemberManager->create($groupMember);

            return $this->redirectToRoute('app_middle_group-member_list');
        }

        return $this->render('middle/group-member/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', methods: ['GET', 'POST'])]
    public function editGroup(GroupMember $groupMember, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(GroupMemberType::class, $groupMember, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'group_member_edit_form',
            'is_edit' => true,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->groupMemberManager->create($groupMember);

            return $this->redirectToRoute('app_middle_group-member_list');
        }

        return $this->render('middle/group-member/edit.html.twig', [
            'form' => $form,
            'groupMember' => $groupMember,
        ]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['GET', 'POST'])]
    public function delete(GroupMember $groupMember, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        if ($request->isMethod('GET')) {
            return $this->redirectToRoute('app_middle_group-member_list');
        }

        $this->groupMemberManager->delete($groupMember);

        return $this->redirectToRoute('app_middle_group-member_list');
    }
}
