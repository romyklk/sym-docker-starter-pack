<?php

namespace App\Manager;

use App\Entity\Budget;
use App\Entity\Entite;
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

    public function withdraw(Budget $budget, Expense $expense): void
    {
        $withdrawalAmount = abs($expense->getAmount());

        $currentAmount = $this->getBalance($budget);

        if ($currentAmount < $withdrawalAmount) {
            throw new \InvalidArgumentException($this->translator->trans('app.expense.error.insufficient_funds'));
        }

        $expense->setAmount($withdrawalAmount);

        $this->entityManager->persist($expense);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.expense.flashMessage.withdraw');
    }

    public function getBalance(Budget $budget): float
    {
        $this->entityManager->refresh($budget);

        return $budget->getAmount();
    }

    public function getTotalExpensesByBudget(Budget $budget, Entite $entite): float
    {
        return $this->expenseRepository->getTotalExpensesByBudget($budget, $entite);
    }
}
