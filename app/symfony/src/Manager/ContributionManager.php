<?php

namespace App\Manager;

use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use App\Entity\Entite;
use App\Message\ContributionMessage;
use App\Repository\ContributionRepository;
use App\Repository\ContributionTransactionRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ContributionManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public ContributionRepository $contributionRepository,
        public ContributionTransactionRepository $transactionRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Contribution[]
     */
    public function listByEntity(Entite $entite): array
    {
        return $this->contributionRepository->getByEntite($entite);
    }

    /**
     * @return Contribution[]
     */
    public function listActiveByEntity(Entite $entite): array
    {
        return $this->contributionRepository->getActiveByEntite($entite);
    }

    public function findById(int $id): ?Contribution
    {
        return $this->contributionRepository->find($id);
    }

    public function create(Contribution $contribution): void
    {
        $this->entityManager->persist($contribution);
        $this->entityManager->flush();

        $this->messageBus->dispatch(new ContributionMessage($contribution));

        $this->flashMessageService->addFlashMessage('success', 'app.contribution.flashMessage.create');
    }

    public function edit(Contribution $contribution): void
    {
        $this->entityManager->persist($contribution);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.contribution.flashMessage.edit');
    }

    public function update(Contribution $contribution): void
    {
        $this->entityManager->persist($contribution);
        $this->entityManager->flush();
    }

    public function delete(Contribution $contribution): void
    {
        $this->entityManager->remove($contribution);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.contribution.flashMessage.delete');
    }

    /**
     * @return ContributionTransaction[]
     */
    public function getContributionTransactions(Contribution $contribution): array
    {
        return $this->transactionRepository->getByContribution($contribution);
    }

    public function addTransaction(Contribution $contribution, ContributionTransaction $transaction): void
    {
        // Vérifier que la contribution permet l'ajout de transactions
        if (!$contribution->canAddTransactions()) {
            throw new \InvalidArgumentException('Impossible d\'ajouter une transaction à une contribution clôturée.');
        }

        $currentBalance = (float) $contribution->getBalance();
        $amount = (float) $transaction->getAmount();
        $newBalance = $currentBalance + $amount;

        $transaction->setContribution($contribution);
        $contribution->setBalance((string) $newBalance); // Cast en string
        $this->entityManager->persist($contribution);
        $this->entityManager->persist($transaction);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.contribution.flashMessage.transaction_added');
    }

    public function deleteTransaction(ContributionTransaction $transaction): void
    {
        $contribution = $transaction->getContribution();

        // Vérifier que la contribution permet la modification de transactions
        if ($contribution && !$contribution->canModifyTransactions()) {
            throw new \InvalidArgumentException('Impossible de supprimer une transaction d\'une contribution clôturée.');
        }

        $this->entityManager->remove($transaction);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.contribution.flashMessage.transaction_deleted');
    }
}
