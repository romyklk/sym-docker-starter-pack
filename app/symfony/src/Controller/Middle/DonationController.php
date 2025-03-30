<?php

namespace App\Controller\Middle;

use App\Entity\Donation;
use App\Entity\Worship;
use App\Form\DonationType;
use App\Manager\DonationManager;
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
    #[Route('/middle/donation', name: 'app_middle_donation_index', methods: ['GET'])]
    public function index(Request $request): Response
    {
        return $this->render('middle/donation/index.html.twig', [
            'donations' => $this->paginator->paginate(
                $this->donationManager->getByCurrentUserEntite(),
                $request->query->getInt('page', 1),
                10
            ),
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/new', name: 'app_middle_donation_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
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
    #[Route('/middle/donation/add/{id}/worship', name: 'app_middle_donation_add_worship', methods: ['GET', 'POST'])]
    public function addByWorship(Worship $worship, Request $request): Response
    {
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
    #[Route('/middle/donation/{id}', name: 'app_middle_donation_show', methods: ['GET'])]
    public function show(Donation $donation): Response
    {
        return $this->render('middle/donation/show.html.twig', [
            'donation' => $donation,
        ]);
    }

    #[IsGranted('VIEW_ENTITE')]
    #[Route('/middle/donation/{id}/edit', name: 'app_middle_donation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Donation $donation): Response
    {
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
    #[Route('/middle/donation/{id}', name: 'app_middle_donation_delete', methods: ['POST'])]
    public function delete(Request $request, Donation $donation): Response
    {
        if ($this->isCsrfTokenValid('delete'.$donation->getId(), $request->getPayload()->getString('_token'))) {
            $this->donationManager->delete($donation);
        }

        return $this->redirectToRoute('app_middle_donation_index', [], Response::HTTP_SEE_OTHER);
    }
}
