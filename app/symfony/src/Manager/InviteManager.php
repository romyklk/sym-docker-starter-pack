<?php

namespace App\Manager;

use App\Entity\Invite;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class InviteManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    public function create(Invite $invite): void
    {
        $this->entityManager->persist($invite);
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.create.success');
    }

    public function update(Invite $invite): void
    {
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.update.success');
    }

    public function delete(Invite $invite): void
    {
        $this->entityManager->remove($invite);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.delete.success');
    }
}
