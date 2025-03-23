<?php

namespace App\Manager;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Repository\ExpenseRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ExpenseManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public ExpenseRepository $expenseRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Expense[]
     */
    public function getByBudget(Budget $budget): array
    {
        return $this->expenseRepository->getByBudget($budget);
    }

    public function create(Expense $expense): void
    {
        $budget = $expense->getBudget();
        if (!$budget) {
            throw new \InvalidArgumentException('Une transaction doit être associée à un budget');
        }

        $amount = abs($expense->getAmount());
        $expense->setAmount($amount);

        $budget->setAmount($budget->getAmount() + $amount);

        $this->entityManager->persist($expense);
        $this->entityManager->persist($budget);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.create');
    }

    public function withdraw(Budget $budget, Expense $expense): void
    {
        $withdrawalAmount = abs($expense->getAmount());

        $currentAmount = $budget->getAmount();

        if ($currentAmount < $withdrawalAmount) {
            throw new \InvalidArgumentException('Fonds insuffisants pour cette opération');
        }

        $expense->setAmount(-$withdrawalAmount);

        $budget->setAmount($currentAmount - $withdrawalAmount);

        $this->entityManager->persist($expense);
        $this->entityManager->persist($budget);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.withdraw');
    }

    public function getBalance(Budget $budget): float
    {
        $this->entityManager->refresh($budget);

        return $budget->getAmount();
    }
}
