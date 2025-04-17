<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Form\AddMemberType;
use App\Manager\MemberManager;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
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
        $form = $this->createForm(AddMemberType::class, $member, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'add_member_from_admin_form',
            'show_picture_field' => true,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                return $this->render('middle/member/add.html.twig', [
                    'form' => $form,
                ]);
            }

            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_middle_member_list');
            }
            $result = $this->memberManager->createFromMember($member, $currentUser);

            if (!$result['success']) {
                $this->addFlash('error', $result['message']);

                return $this->render('middle/member/add.html.twig', [
                    'form' => $form,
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
            'form' => $form,
        ]);
    }

    #[Route('/list', name: 'list')]
    public function list(
        Request $request,
        #[MapQueryParameter] string $sort_by = 'createdAt',
        #[MapQueryParameter] string $direction = 'DESC',
        #[MapQueryParameter(name: 'search')] ?string $keyword = null,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $query = null;
        if ($keyword) {
            $query = $this->memberManager->searchMembers($user, $keyword, $sort_by, $direction);
        } else {
            $query = $this->memberManager->listByEntiteSorted($user, $sort_by, $direction);
        }

        $pagination = $this->paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('middle/member/list.html.twig', [
            'members' => $pagination,
            'sortBy' => $sort_by,
            'direction' => $direction,
            'keyword' => $keyword,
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

        $form = $this->createForm(AddMemberType::class, $member, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'add_member_from_admin_form',
            'show_picture_field' => false,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if (!$form->isValid()) {
                return $this->render('middle/member/edit.html.twig', [
                    'form' => $form,
                    'member' => $result['member'],
                ]);
            }

            try {
                if ($isCurrentUser) {
                    $this->entityManager->flush();
                    $member->setPictureFile(null);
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
            'form' => $form,
            'member' => $result['member'],
        ]);
    }

    #[Route('/delete/{id}', name: 'delete', methods: ['POST'])]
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

    #[Route('/toggle-status/{id}', name: 'toggle_status', methods: ['GET', 'POST'])]
    public function toggleStatus(#[MapEntity] User $member, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            $this->addFlash('error', $this->translator->trans('app.user.api.error.not_authenticated'));

            return $this->redirectToRoute('app_middle_member_list');
        }

        if (!$this->memberManager->canViewMember($currentUser, $member)) {
            $this->addFlash('error', $this->translator->trans('app.user.api.error.no_member_access'));

            return $this->redirectToRoute('app_middle_member_list');
        }

        $result = $this->memberManager->toggleMemberStatus($member);

        if ($result['success']) {
            $this->addFlash('success', $result['message']);
        } else {
            $this->addFlash('error', $result['message']);
        }

        $referer = $request->headers->get('referer');
        if ($referer) {
            return $this->redirect($referer);
        }

        return $this->redirectToRoute('app_middle_member_list');
    }

    #[Route('/upload-profile-picture/{id}', name: 'upload_profile_picture', methods: ['POST'])]
    public function uploadProfilePicture(#[MapEntity] User $member, Request $request): JsonResponse
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.member.api.error.not_authenticated'),
            ], Response::HTTP_FORBIDDEN);
        }

        $result = $this->memberManager->getMember($member, $currentUser);

        if (!$result['success']) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.member.api.error.no_member_access'),
            ], Response::HTTP_FORBIDDEN);
        }

        $member = $result['member'];

        try {
            $file = $request->files->get('pictureFile');

            if (!$file) {
                return new JsonResponse([
                    'success' => false,
                    'message' => $this->translator->trans('app.member.upload_picture.error.no_file'),
                ], Response::HTTP_BAD_REQUEST);
            }
            $member->setPictureFile($file);
            $this->entityManager->flush();
            $imageUrl = '';
            if ($member->getPicture()) {
                $imageUrl = $request->getSchemeAndHttpHost().'/uploads/members/'.$member->getPicture();
            }

            $this->addFlash('success', $this->translator->trans('app.member.upload_picture.success'));

            return new JsonResponse([
                'success' => true,
                'imageUrl' => $imageUrl,
                'message' => $this->translator->trans('app.member.upload_picture.success'),
            ]);
        } catch (\Exception $e) {
            $this->addFlash('error', $this->translator->trans('app.member.upload_picture.error.general'));

            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.member.upload_picture.error.general'),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
