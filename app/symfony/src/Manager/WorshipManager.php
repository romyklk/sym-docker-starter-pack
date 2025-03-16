<?php

namespace App\Manager;

use App\Entity\Worship;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class WorshipManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    public function create(Worship $worship): void
    {
        $this->entityManager->persist($worship);
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.create.success');
    }

    public function update(Worship $worship): void
    {
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.update.success');
    }

    public function delete(Worship $worship): void
    {
        $this->entityManager->remove($worship);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.delete.success');
    }
}
