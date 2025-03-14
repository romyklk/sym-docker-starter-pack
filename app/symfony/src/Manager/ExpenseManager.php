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
        $this->entityManager->getRepository(Budget::class)->updateBudgetAmount($expense->getBudget(), $expense->getAmount());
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
