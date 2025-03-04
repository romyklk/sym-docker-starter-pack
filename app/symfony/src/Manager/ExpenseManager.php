<?php

namespace App\Manager;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Repository\ExpenseRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ExpenseManager
{
    public function __construct(
        public EntityManagerInterface $entityManager,
        public ExpenseRepository $expenseRepository,
        public TranslatorInterface $translator,
        public FlashMessageService $flashMessageService,
    ) {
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
        $this->entityManager->persist($expense);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.create');
    }

    public function edit(Expense $expense): void
    {
        $this->entityManager->persist($expense);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.edit');
    }

    public function delete(Expense $expense): void
    {
        $this->entityManager->remove($expense);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.delete');
    }
}
