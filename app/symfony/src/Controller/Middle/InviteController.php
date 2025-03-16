<?php

namespace App\Controller\Middle;

use App\Entity\Invite;
use App\Form\InviteType;
use App\Manager\InviteManager;
use App\Repository\InviteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('middle/invite', name: 'app_middle_invite_')]
#[IsGranted('VIEW_ENTITE')]
final class InviteController extends AbstractController
{
    public function __construct(private readonly InviteManager $inviteManager)
    {
    }

    #[Route(name: 'index', methods: ['GET'])]
    public function index(InviteRepository $inviteRepository): Response
    {
        return $this->render('middle/invite/index.html.twig', [
            'invites' => $inviteRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_invite_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $invite = new Invite();
        $form = $this->createForm(InviteType::class, $invite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->inviteManager->create($invite);

            return $this->redirectToRoute('app_middle_invite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/invite/new.html.twig', [
            'invite' => $invite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Invite $invite): Response
    {
        return $this->render('middle/invite/show.html.twig', [
            'invite' => $invite,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Invite $invite): Response
    {
        $form = $this->createForm(InviteType::class, $invite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->inviteManager->update($invite);

            return $this->redirectToRoute('app_middle_invite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/invite/edit.html.twig', [
            'invite' => $invite,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Invite $invite): Response
    {
        if ($this->isCsrfTokenValid('delete'.$invite->getId(), $request->getPayload()->getString('_token'))) {
            $this->inviteManager->delete($invite);
        }

        return $this->redirectToRoute('app_middle_invite_index', [], Response::HTTP_SEE_OTHER);
    }
}
