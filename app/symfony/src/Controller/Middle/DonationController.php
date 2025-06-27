<?php

namespace App\Controller\Middle;

use App\Entity\Donation;
use App\Entity\User;
use App\Entity\Worship;
use App\Form\DonationType;
use App\Manager\DonationManager;
use App\Security\Voter\AccessVoter;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DonationController extends AbstractController
{
    public function __construct(
        private DonationManager $donationManager,
        private PaginatorInterface $paginator,
    ) {
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/{_locale}', name: 'app_middle_donation_index', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['GET'])]
    public function index(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/donation/index.html.twig', [
            'donations' => $this->paginator->paginate(
                $this->donationManager->getByCurrentUserEntite(),
                $request->query->getInt('page', 1),
                10
            ),
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/new/{_locale}', name: 'app_middle_donation_new', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['GET', 'POST'])]
    public function new(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $donation = new Donation();
        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->donationManager->create($donation);

            return $this->redirectToRoute('app_middle_donation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/donation/new.html.twig', [
            'donation' => $donation,
            'form' => $form,
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/add/{id}/worship/{_locale}', name: 'app_middle_donation_add_worship', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['GET', 'POST'])]
    public function addByWorship(Worship $worship, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $donation = new Donation();
        $donation->setWorship($worship);
        $form = $this->createForm(DonationType::class, $donation, ['worship' => $worship]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->donationManager->create($donation);

            return $this->redirectToRoute('app_middle_worship_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/donation/add.html.twig', [
            'donation' => $donation,
            'form' => $form,
            'worship' => $worship,
            'donations' => $this->donationManager->getByWorship($worship),
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/{id}/{_locale}', name: 'app_middle_donation_show', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['GET'])]
    public function show(Donation $donation, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/donation/show.html.twig', [
            'donation' => $donation,
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/{id}/edit/{_locale}', name: 'app_middle_donation_edit', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Donation $donation, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->donationManager->edit($donation);

            return $this->redirectToRoute('app_middle_donation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('middle/donation/edit.html.twig', [
            'donation' => $donation,
            'form' => $form,
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/{id}/{_locale}', name: 'app_middle_donation_delete', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'], methods: ['DELETE', 'POST'])]
    public function delete(Request $request, Donation $donation, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        if ($this->isCsrfTokenValid('delete'.$donation->getId(), $request->getPayload()->getString('_token'))) {
            $this->donationManager->delete($donation);
        }

        return $this->redirectToRoute('app_middle_donation_index', [], Response::HTTP_SEE_OTHER);
    }
}
