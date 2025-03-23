<?php

namespace App\Manager;

use App\Entity\Budget;
use App\Entity\Entite;
use App\Message\BudgetMessage;
use App\Repository\BudgetRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class BudgetManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public BudgetRepository $budgetRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Budget[]
     */
    public function listByEntity(Entite $entite): array
    {
        return $this->budgetRepository->getByEntity($entite);
    }

    public function create(Budget $budget): void
    {
        $this->entityManager->persist($budget);
        $this->entityManager->flush();

        $budgetMessage = new BudgetMessage($budget);
        $this->messageBus->dispatch($budgetMessage);

        $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.create');
    }

    public function edit(Budget $budget): void
    {
        $initialAmount = $budget->getAmount();
        $budget->setAmount($initialAmount);

        $this->entityManager->persist($budget);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.edit');
    }

    public function toggleFavorite(Budget $budget): bool
    {
        $budget->setFavorite(!$budget->isFavorite());
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(
            'success',
            $budget->isFavorite() ? 'budget.flashMessage.favorite' : 'budget.flashMessage.unfavorite'
        );

        return $budget->isFavorite();
    }

    /**
     * @return Budget[]
     */
    public function listFavoriteByEntity(Entite $entite): array
    {
        return $this->budgetRepository->findAllFavoriteByEntity($entite);
    }

    /**
     * @return Budget[]
     */
    public function listNotFavoriteByEntity(Entite $entite): array
    {
        return $this->budgetRepository->findAllNotFavoriteByEntity($entite);
    }

    /**
     * @return array<string, mixed>
     */
    public function getBudgetWithTransactionSummary(Budget $budget, Entite $entite): array
    {
        $deposits = $this->budgetRepository->getDepositsSum($budget, $entite);
        $withdrawals = $this->budgetRepository->getWithdrawalsSum($budget, $entite);

        $total = $budget->getAmount() - $withdrawals;

        return [
            'budget' => $budget,
            'deposits' => $deposits,
            'withdrawals' => $withdrawals,
            'total' => $total,
            'transaction_count' => count($budget->getExpenses()),
            'percentage_used' => $budget->getAmount() > 0 ? min(100, ($withdrawals / $budget->getAmount()) * 100) : 0,
        ];
    }
}
