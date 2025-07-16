<?php

declare(strict_types=1);

namespace App\Controller\Middle;

use App\DTO\ContributionFilterDTO;
use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use App\Entity\User;
use App\Enum\ContributionStatusEnum;
use App\Form\ContributionCreateType;
use App\Form\ContributionTransactionType;
use App\Manager\ContributionManager;
use App\Service\Contribution\ContributionFilterService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/contribution/{_locale}', name: 'app_middle_contribution_')]
#[IsGranted('VIEW_ENTITE')]
class ContributionController extends AbstractController
{
    public function __construct(
        private readonly ContributionManager $contributionManager,
        private readonly ContributionFilterService $filterService,
    ) {
    }

    #[Route('/list', name: 'list')]
    public function list(
        #[MapQueryString] ContributionFilterDTO $filters = new ContributionFilterDTO(),
    ): Response {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            throw new \LogicException('Utilisateur requis.');
        }

        $church = $userCurrent->getEntite();
        if (null === $church) {
            throw new \LogicException('Église requise.');
        }

        // Récupération des contributions filtrées avec cache automatique
        $contributions = $this->filterService->getFilteredContributions($church, $filters);

        // Statistiques optionnelles pour l'affichage
        $stats = $this->filterService->getContributionStats($church);

        return $this->render('middle/contribution/list.html.twig', [
            'contributions' => $contributions,
            'filters' => $filters,
            'stats' => $stats,
        ]);
    }

    #[Route('/create', name: 'create')]
    public function create(Request $request): Response
    {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            throw new \LogicException('Utilisateur requis.');
        }

        $contribution = new Contribution();
        $contribution->setChurch($userCurrent->getEntite());
        $contribution->setCreatedBy($userCurrent);
        $contribution->setBalance('0');
        $form = $this->createForm(ContributionCreateType::class, $contribution);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->contributionManager->create($contribution);

            return $this->redirectToRoute('app_middle_contribution_list');
        }

        return $this->render('middle/contribution/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete-contribution', name: 'detele_contribution')]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Contribution $contribution): Response
    {
        $this->contributionManager->delete($contribution);

        return $this->redirectToRoute('app_middle_contribution_list');
    }

    #[Route('/{id}/close-contribution', name: 'close_contribution')]
    public function close(Contribution $contribution): Response
    {
        $contribution->close();
        $this->contributionManager->update($contribution);

        $this->addFlash('success', 'La contribution a été clôturée avec succès.');

        return $this->redirectToRoute('app_middle_contribution_list');
    }

    #[Route('/{id}/reopen-contribution', name: 'reopen_contribution')]
    public function reopen(Contribution $contribution): Response
    {
        $contribution->setStatus(ContributionStatusEnum::ACTIVE);
        $this->contributionManager->update($contribution);

        $this->addFlash('success', 'La contribution a été réouverte avec succès.');

        return $this->redirectToRoute('app_middle_contribution_list');
    }

    #[Route('/details/{id}', name: 'show')]
    public function show(Request $request, int $id): Response
    {
        $userCurrent = $this->getUser();
        if (!$userCurrent instanceof User) {
            throw new \LogicException('Utilisateur requis.');
        }

        $contribution = $this->contributionManager->findById($id);
        if (!$contribution) {
            throw $this->createNotFoundException('Contribution non trouvée avec l\'ID: '.$id);
        }

        $contributionTransaction = new ContributionTransaction();
        $contributionTransaction->setContribution($contribution);
        $contributionTransaction->setCreatedBy($userCurrent);
        $form = $this->createForm(ContributionTransactionType::class, $contributionTransaction);

        // Vérifier si la contribution permet l'ajout de transactions
        if ($contribution->canAddTransactions()) {
            // Vérifier s'il y a une incohérence AVANT d'ajouter une transaction
            if ($this->contributionManager->hasBalanceInconsistency($contribution)) {
                $difference = $this->contributionManager->getBalanceDifference($contribution);
                $this->addFlash('error', sprintf(
                    'Incohérence détectée dans les données (écart: %.2f€). Ajout de transaction bloqué.',
                    $difference
                ));
                $this->addFlash('warning', 'Veuillez d\'abord corriger l\'incohérence en utilisant "Recalculer le solde".');
            } else {
                $form->handleRequest($request);

                if ($form->isSubmitted() && $form->isValid()) {
                    $this->contributionManager->addTransaction($contribution, $contributionTransaction);

                    return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
                }
            }
        } else {
            // Si la contribution est clôturée et qu'une tentative d'ajout est faite
            if ($request->isMethod('POST')) {
                $this->addFlash('error', 'Impossible d\'ajouter une transaction à une contribution clôturée.');

                return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
            }
        }

        return $this->render('middle/contribution/show.html.twig', [
            'form' => $form,
            'contribution' => $contribution,
            'transactions' => $this->contributionManager->getContributionTransactions($contribution),
            'hasBalanceInconsistency' => $this->contributionManager->hasBalanceInconsistency($contribution),
            'balanceDifference' => $this->contributionManager->getBalanceDifference($contribution),
        ]);
    }

    #[Route('/{id}/delete-transaction', name: 'delete_transaction')]
    public function deleteTransaction(ContributionTransaction $transaction): Response
    {
        $contribution = $transaction->getContribution();

        // Vérifier si la contribution permet la modification de transactions
        if (!$contribution->canModifyTransactions()) {
            $this->addFlash('error', 'Impossible de supprimer une transaction d\'une contribution clôturée.');

            return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
        }

        // Vérifier s'il y a déjà une incohérence AVANT la suppression
        if ($this->contributionManager->hasBalanceInconsistency($contribution)) {
            $difference = $this->contributionManager->getBalanceDifference($contribution);
            $this->addFlash('error', sprintf(
                'Incohérence détectée dans les données (écart: %.2f€). Suppression bloquée.',
                $difference
            ));
            $this->addFlash('warning', 'Veuillez d\'abord corriger l\'incohérence en utilisant "Recalculer le solde" ou contactez un administrateur.');

            return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
        }

        try {
            $this->contributionManager->deleteTransaction($transaction);
        } catch (\InvalidArgumentException $e) {
            // En cas d'incohérence de solde, proposer une solution
            $this->addFlash('error', $e->getMessage());
            $this->addFlash('info', 'Si vous êtes sûr de vouloir supprimer cette transaction malgré l\'incohérence, utilisez le bouton "Forcer la suppression" ou contactez un administrateur.');

            return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
        }

        return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
    }

    #[Route('/{id}/force-delete-transaction', name: 'force_delete_transaction')]
    #[IsGranted('ROLE_ADMIN')]
    public function forceDeleteTransaction(ContributionTransaction $transaction): Response
    {
        $contribution = $transaction->getContribution();

        // Vérifier si la contribution permet la modification de transactions
        if (!$contribution->canModifyTransactions()) {
            $this->addFlash('error', 'Impossible de supprimer une transaction d\'une contribution clôturée.');

            return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
        }

        $this->contributionManager->forceDeleteTransactionWithRecalculation($transaction);

        return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
    }

    #[Route('/{id}/recalculate-balance', name: 'recalculate_balance')]
    #[IsGranted('ROLE_ADMIN')]
    public function recalculateBalance(Contribution $contribution): Response
    {
        // Vérifier s'il y a vraiment une incohérence
        if ($this->contributionManager->hasBalanceInconsistency($contribution)) {
            $difference = $this->contributionManager->getBalanceDifference($contribution);
            $this->contributionManager->recalculateBalance($contribution);

            $this->addFlash('success', sprintf(
                'Le solde a été recalculé. Écart corrigé : %.2f€',
                $difference
            ));
        } else {
            $this->addFlash('info', 'Aucune incohérence détectée. Le solde est correct.');
        }

        return $this->redirectToRoute('app_middle_contribution_show', ['id' => $contribution->getId()]);
    }
}
