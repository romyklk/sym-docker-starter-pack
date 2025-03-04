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

class BudgetManager
{
    public function __construct(
        public EntityManagerInterface $entityManager,
        public BudgetRepository $budgetRepository,
        public TranslatorInterface $translator,
        public FlashMessageService $flashMessageService,
        public MessageBusInterface $messageBus,
    ) {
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

        // send mail by message
        $budgetMessage = new BudgetMessage($budget);
        $this->messageBus->dispatch($budgetMessage);

        $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.create');
    }

    public function edit(Budget $budget): void
    {
        $this->entityManager->persist($budget);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.edit');
    }

    public function delete(Budget $budget): void
    {
        $this->entityManager->remove($budget);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.delete');
    }
}
