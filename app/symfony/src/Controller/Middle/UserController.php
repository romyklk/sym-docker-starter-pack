<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Entity\LinkRegister;
use App\Form\UserRegisterType;
use App\Manager\UserRegisterManager;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/user', name: 'app_middle_user_')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly UserRegisterManager $userRegisterManager,
    ) {
    }

    #[Route('/{token}/register', name: 'register')]
    public function register(
        Request $request,
        #[MapEntity(mapping: ['token' => 'token'])] LinkRegister $linkRegister,
        #[CurrentUser] ?UserInterface $user
    ): Response {

        if ($user) {
            return $this->redirectToRoute('app_middle_user_profil_account', ['id' => $user->getId()]);
        }

        $userRegister = new User();

        if ($linkRegister->getExpireDate() < new \DateTime()) {
            $this->addFlash('danger', 'Le lien a expiré');

            //return $this->redirectToRoute('app_middle_user_register', ['token' => $linkRegister->getToken()]);
            return $this->redirectToRoute('app_login');
        }


        $form = $this->createForm(UserRegisterType::class, $userRegister);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $userRegister->setEntite($linkRegister->getUser()->getEntite());

            $this->userRegisterManager->create($userRegister);

            $this->addFlash('success', 'Votre compte a bien été créé');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('middle/user/register.html.twig', [
            'form' => $form->createView(),
            'organization' => $linkRegister->getUser()->getEntite()->getOrganization()
        ]);
    }
}
