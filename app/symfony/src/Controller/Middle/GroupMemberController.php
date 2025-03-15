<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Entity\GroupMember;
use App\Form\GroupMemberType;
use App\Manager\GroupMemberManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/middle/group-member', name: 'app_middle_group-member_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberController extends AbstractController
{
    public function __construct(
        public GroupMemberManager $groupMemberManager,
        private PaginatorInterface $paginator,
    ) {}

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

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'message' => 'Groupe créé avec succès',
                ]);
            }

            return $this->redirectToRoute('app_middle_group-member_list');
        }

        $query = $this->groupMemberManager->listGroupByEntite($currentUser->getEntite());
        $pagination = $this->paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );

        return $this->render('middle/group-member/group.html.twig', [
            'groupMembers' => $pagination,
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

    #[Route('/delete/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(GroupMember $groupMember): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $this->groupMemberManager->delete($groupMember);

        // Retourner une réponse JSON avec les bons headers
        $response = new JsonResponse(['success' => true]);
        $response->headers->set('Content-Type', 'application/json');
        return $response;
    }
}
