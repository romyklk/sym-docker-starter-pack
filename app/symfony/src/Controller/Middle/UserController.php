<?php

namespace App\Controller\Middle;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Form\UserRegisterType;
use App\Manager\UserRegisterManager;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/user', name: 'app_middle_user_')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly UserRegisterManager $userRegisterManager,
        private readonly SerializerInterface $serializer,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/{token}/register', name: 'register')]
    public function register(
        Request $request,
        #[MapEntity(mapping: ['token' => 'token'])] LinkRegister $linkRegister,
        #[CurrentUser] ?UserInterface $user,
    ): Response {
        if ($user instanceof User) {
            return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $user->getId()]);
        }

        $userRegister = new User();

        if ($linkRegister->getExpireDate() < new \DateTime()) {
            $this->addFlash('danger', $this->translator->trans('app.register.flash.error.link_expired'));

            // return $this->redirectToRoute('app_middle_user_register', ['token' => $linkRegister->getToken()]);
            return $this->redirectToRoute('app_login');
        }

        $form = $this->createForm(UserRegisterType::class, $userRegister);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $userRegister->setEntite($linkRegister->getUser()->getEntite());

            $this->userRegisterManager->create($userRegister);

            $this->addFlash('success', $this->translator->trans('app.register.flash.success.account_created'));

            $this->userRegisterManager->addMemberToLinkRegisterGroup($userRegister, $linkRegister);

            return $this->redirectToRoute('app_login');
        }

        return $this->render('middle/user/register.html.twig', [
            'form' => $form->createView(),
            'organization' => $linkRegister->getUser()->getEntite()->getOrganization(),
        ]);
    }

    #[Route('/{token}/members', name: 'members', methods: ['GET'])]
    public function getMembers(
        Request $request,
        #[MapEntity(mapping: ['token' => 'token'])] LinkRegister $linkRegister,
        #[CurrentUser] ?UserInterface $currentUser,
    ): JsonResponse {
        if (!$request->isXmlHttpRequest()) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.user.api.error.bad_request'),
            ], Response::HTTP_BAD_REQUEST);
        }

        if (!$currentUser) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.user.api.error.not_authenticated'),
            ], Response::HTTP_UNAUTHORIZED);
        }

        try {
            $members = [];
            foreach ($linkRegister->getLinkRegisterGroups() as $group) {
                if ($member = $group->getMember()) {
                    $members[] = $member;
                }
            }

            $data = [
                'success' => true,
                'members' => $members,
                'total' => count($members),
            ];

            $json = $this->serializer->serialize($data, 'json', [
                'circular_reference_handler' => function ($object) {
                    return $object->getId();
                },
            ]);

            return new JsonResponse($json, Response::HTTP_OK, [], true);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => $this->translator->trans('app.user.api.error.server_error'),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
