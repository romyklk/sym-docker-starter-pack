<?php

namespace App\Controller\Middle;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Form\LinkRegisterType;
use App\Manager\LinkRegisterManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/link-register', name: 'app_middle_link-register_')]
#[IsGranted('VIEW_ENTITE')]
final class LinkRegisterController extends AbstractController
{
    public function __construct(
        private readonly LinkRegisterManager $linkRegisterManager,
    ) {
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User not found or not authorized.');
        }

        $linkRegister = new LinkRegister();
        $form = $this->createForm(LinkRegisterType::class, $linkRegister);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $linkRegister->setUser($user);
            $this->linkRegisterManager->create($linkRegister);
            $this->addFlash('success', 'Le lien d\'inscription a été créé avec succès.');

            return $this->redirectToRoute('app_middle_link-register_list');
        }

        return $this->render('middle/link-register/list.html.twig', [
            'links' => $this->linkRegisterManager->listByOrganization($user),
            'form' => $form->createView(),
        ]);
    }
}
