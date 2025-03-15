<?php

namespace App\Controller\Middle;

use App\Entity\GroupMember;
use App\Entity\GroupMemberList;
use App\Entity\User;
use App\Form\GroupMemberListType;
use App\Manager\GroupMemberListManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;

#[Route('/middle/group-member-list', name: 'app_middle_group-member-list_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberListController extends AbstractController
{
    public function __construct(
        public GroupMemberListManager $groupMemberListManager,
        private PaginatorInterface $paginator,
        private TranslatorInterface $translator,
        private ChartBuilderInterface $chartBuilder
    ) {}

    #[Route('/list/{id}/group', name: 'list')]
    public function list(
        GroupMember $groupMember,
        Request $request,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $groupMemberList = new GroupMemberList();
        $form = $this->createForm(GroupMemberListType::class, $groupMemberList, [
            'entite' => $groupMember->getEntite(),
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupMemberList->setGroupe($groupMember);
            $this->groupMemberListManager->addUserToGroup($groupMemberList);

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'message' => $this->translator->trans('app.group-member-list.action.create.success')
                ]);
            }

            return $this->redirectToRoute('app_middle_group-member-list_list', ['id' => $groupMember->getId()]);
        }

        $members = $this->groupMemberListManager->listByGroup($groupMember);


        $pagination = $this->paginator->paginate(
            $members,  // Utiliser directement le résultat
            $request->query->getInt('page', 1),
            6
        );

        $stats = $this->groupMemberListManager->getGroupStats($groupMember, $this->chartBuilder);

        return $this->render('middle/group-member-list/list.html.twig', [
            'groupMemberLists' => $pagination,
            'groupMember' => $groupMember,
            'form' => $form,
            'stats' => $stats
        ]);
    }

    #[Route('/delete/{id}', name: 'delete')]
    public function delete(GroupMemberList $groupMemberList): Response
    {
        $this->groupMemberListManager->delete($groupMemberList);

        return $this->redirectToRoute('app_middle_group-member-list_list', ['id' => $groupMemberList->getGroupe()->getId()]);
    }
}
