<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Manager\MemberManager;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('middle/member', name: 'app_middle_member_')]
#[IsGranted('VIEW_ENTITE')]
final class MemberController extends AbstractController
{
    public function __construct(
        private readonly MemberManager $memberManager,
        private readonly EntityManagerInterface $entityManager,
        private readonly MailerService $mailerService,
        private readonly PaginatorInterface $paginator,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/add', name: 'add')]
    public function index(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = new User();
        $form = $this->createForm(AddMemberType::class, $member);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            
            if (!$form->isValid()) {
                return $this->render('middle/member/add.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_middle_member_list');
            }

            // Vérifier si l'email existe déjà
            $result = $this->memberManager->createFromMember($member, $currentUser);

            if (!$result['success']) {
                $this->addFlash('error', $result['message']);

                return $this->render('middle/member/add.html.twig', [
                    'form' => $form->createView(),
                ]);
            }

            try {
                $this->mailerService->send(
                    $this->translator->trans('app.member.email.welcome_subject'),
                    'no-reply@church-manager.com',
                    $member->getEmail(),
                    'emails/create_member_account.html.twig',
                    [
                        'member' => $member,
                        'password' => $result['password'],
                    ]
                );
                $this->addFlash('success', $this->translator->trans('app.member.flash.created.success'));
            } catch (\Exception $e) {
                $this->addFlash('warning', $this->translator->trans('app.member.flash.created.email_failed', ['%password%' => $result['password']]));
            }

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'redirect' => $this->generateUrl('app_middle_member_list'),
                ]);
            }

            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/member/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $membersQuery = $this->memberManager->listByEntite($user);

        $pagination = $this->paginator->paginate(
            $membersQuery,
            $request->query->getInt('page', 1),
            5 // Items per page
        );

        return $this->render('middle/member/list.html.twig', [
            'members' => $pagination,
        ]);
    }

    #[Route('/show/{id}', name: 'show', methods: ['GET'])]
    public function show(#[MapEntity] User $member): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/member/show.html.twig', [
            'member' => $result['member'],
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(#[MapEntity] User $member, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        $member = $result['member'];
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $isCurrentUser = $member->getId() === $currentUser->getId();

        $form = $this->createForm(AddMemberType::class, $member);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                return $this->render('middle/member/edit.html.twig', [
                    'form' => $form->createView(),
                    'member' => $result['member'],
                ]);
            }

            try {
                if ($isCurrentUser) {
                    // On sauvegarde d'abord les modifications
                    $this->entityManager->flush();
                    // On retire le File avant la mise en session
                    $member->setPictureFile(null);
                    // On recharge l'entité depuis la BDD
                    $this->entityManager->refresh($member);
                } else {
                    $this->entityManager->flush();
                }

                $this->addFlash('success', $this->translator->trans('app.member.flash.updated'));

                return $this->redirectToRoute('app_middle_member_show', ['id' => $member->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('error', $this->translator->trans('app.member.flash.error.update'));
            }
        }

        return $this->render('middle/member/edit.html.twig', [
            'form' => $form->createView(),
            'member' => $result['member'],
        ]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['GET'])]
    public function delete(#[MapEntity] User $member): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            $this->addFlash('error', $result['message']);

            return $this->redirectToRoute('app_middle_member_list');
        }

        $this->memberManager->deleteMember($result['member']);

        $this->addFlash('success', $this->translator->trans('app.member.flash.deleted'));

        return $this->redirectToRoute('app_middle_member_list');
    }

    #[Route('/toggle-status/{id}', name: 'toggle_status', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function toggleStatus(#[MapEntity] User $member, Request $request): Response
    {
        if (!$request->isXmlHttpRequest()) {
            return new Response('', Response::HTTP_BAD_REQUEST);
        }

        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.user.api.error.not_authenticated')
            ], Response::HTTP_FORBIDDEN);
        }

        if (!$this->memberManager->canViewMember($currentUser, $member)) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.user.api.error.no_member_access')
            ], Response::HTTP_FORBIDDEN);
        }

        try {
            $member->setEnabled(!$member->isEnabled());
            $this->entityManager->flush();

            $messageKey = $member->isEnabled() 
                ? 'app.user.api.success.status_updated.enabled'
                : 'app.user.api.success.status_updated.disabled';
            $message = $this->translator->trans($messageKey);

            $this->addFlash('success', $message);

            return new JsonResponse([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            $message = $this->translator->trans('app.user.api.error.status_update');
            $this->addFlash('error', $message);

            return new JsonResponse([
                'success' => false,
                'message' => $message
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
