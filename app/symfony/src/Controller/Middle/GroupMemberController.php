<?php

namespace App\Controller\Middle;

use App\Entity\GroupMember;
use App\Entity\User;
use App\Form\GroupMemberType;
use App\Manager\GroupMemberManager;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/middle/group-member', name: 'app_middle_group-member_')]
#[IsGranted('VIEW_ENTITE')]
final class GroupMemberController extends AbstractController
{
    public function __construct(
        public GroupMemberManager $groupMemberManager,
        private PaginatorInterface $paginator,
        private TranslatorInterface $translator,
    ) {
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

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                $groupMember->setEntite($currentUser->getEntite());
                $this->groupMemberManager->create($groupMember);

                if ($request->isXmlHttpRequest()) {
                    return $this->json([
                        'success' => true,
                        'message' => $this->translator->trans('app.group_member.create.success'),
                    ]);
                }

                return $this->redirectToRoute('app_middle_group-member_list');
            } elseif ($request->isXmlHttpRequest()) {
                $errors = [];
                foreach ($form->getErrors(true) as $error) {
                    $fieldName = $error->getOrigin()->getName();
                    $errors[$fieldName] = $error->getMessage();
                }

                // Retourner les erreurs en JSON avec un statut 422 (Unprocessable Entity)
                return $this->json([
                    'success' => false,
                    'errors' => $errors,
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }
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

    #[Route('/edit/{id}/group', name: 'edit_group', methods: ['POST'])]
    public function editGroup(GroupMember $groupMember, Request $request): JsonResponse
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $groupMember->setName($request->request->get('name'));
        $groupMember->setDescription($request->request->get('description'));

        $this->groupMemberManager->create($groupMember);

        return new JsonResponse(['success' => true]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(GroupMember $groupMember): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $this->groupMemberManager->delete($groupMember);

        $response = new JsonResponse(['success' => true]);
        $response->headers->set('Content-Type', 'application/json');

        return $response;
    }
}
