<?php

declare(strict_types=1);

namespace App\Controller\Middle;

use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use App\Entity\User;
use App\Form\ContributionTransactionType;
use App\Form\ContributionType;
use App\Manager\ContributionManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/contribution/{_locale}', name: 'app_middle_contribution_')]
#[IsGranted('VIEW_ENTITE')]
class ContributionController extends AbstractController
{
    public function __construct(private readonly ContributionManager $contributionManager)
    {
    }

    #[Route('/list', name: 'list')]
    public function list(Request $request): Response
    {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            throw new \LogicException('Utilisateur requis.');
        }
        $contribution = new Contribution();
        $contribution->setChurch($userCurrent->getEntite());
        $contribution->setCreatedBy($userCurrent);
        $contribution->setBalance(0);
        $form = $this->createForm(ContributionType::class, $contribution);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->contributionManager->create($contribution);

            return $this->redirectToRoute('app_middle_contribution_list');
        }

        return $this->render('middle/contribution/list.html.twig', [
            'form' => $form,
            'contributions' => $this->contributionManager->listByEntity($userCurrent->getEntite()),
        ]);
    }

    #[Route('/{id}/delete-contribution', name: 'detele_contribution')]
    public function delete(Contribution $contribution): Response
    {
        $this->contributionManager->delete($contribution);

        return $this->redirectToRoute('app_middle_contribution_list');
    }

    #[Route('/{id}', name: 'show')]
    public function show(Contribution $contribution, Request $request): Response
    {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            throw new \LogicException('Utilisateur requis.');
        }

        $contributionTransaction = new ContributionTransaction();
        $contributionTransaction->setContribution($contribution);
        $contributionTransaction->setCreatedBy($userCurrent);
        $form = $this->createForm(ContributionTransactionType::class, $contributionTransaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->contributionManager->addTransaction($contribution, $contributionTransaction);

            return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
        }

        return $this->render('middle/contribution/show.html.twig', [
            'form' => $form,
            'contribution' => $contribution,
            'transactions' => $this->contributionManager->getContributionTransactions($contribution),
        ]);
    }

    #[Route('/{id}/delete-transaction', name: 'delete_transaction')]
    public function deleteTransaction(ContributionTransaction $transaction): Response
    {
        $this->contributionManager->deleteTransaction($transaction);

        return $this->redirectToRoute('app_middle_contribution_show', ['id' => $transaction->getContribution()->getId()]);
    }
}
