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

        // send mail by message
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

    /*  public function delete(Budget $budget): void
     {
         $this->entityManager->remove($budget);
         $this->entityManager->flush();

         $this->flashMessageService->addFlashMessage('success', 'budget.flashMessage.delete');
     } */

    public function toggleFavorite(Budget $budget): bool
    {
        $budget->setFavorite(!$budget->isFavorite());
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(
            'success', $budget->isFavorite() ? 'budget.flashMessage.favorite' : 'budget.flashMessage.unfavorite'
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
}
