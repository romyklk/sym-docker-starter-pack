<?php

namespace App\Manager;

use App\Entity\Donation;
use App\Entity\Worship;
use App\Repository\DonationRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class DonationManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public DonationRepository $expenseRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Donation[]
     */
    public function getByWorship(Worship $worship): array
    {
        return $this->expenseRepository->getByWorship($worship);
    }

    public function create(Donation $donation): void
    {
        $this->entityManager->persist($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.create');
    }

    public function edit(Donation $donation): void
    {
        $this->entityManager->persist($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.edit');
    }

    public function delete(Donation $donation): void
    {
        $this->entityManager->remove($donation);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'expense.flashMessage.delete');
    }
}
