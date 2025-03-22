<?php

namespace App\Manager;

use App\Entity\NewMember;
use App\Entity\Worship;
use App\Repository\NewMemberRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class NewMemberManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly NewMemberRepository $newMemberRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return NewMember[]
     */
    public function getByWorship(Worship $worship): array
    {
        return $this->newMemberRepository->getByWorship($worship);
    }

    public function create(NewMember $member): void
    {
        $this->entityManager->persist($member);
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'member.create.success');
    }

    public function update(NewMember $member): void
    {
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'member.update.success');
    }

    public function delete(NewMember $member): void
    {
        $this->entityManager->remove($member);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'member.delete.success');
    }
}
