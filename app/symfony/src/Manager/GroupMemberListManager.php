<?php

namespace App\Manager;

use App\Entity\GroupMember;
use App\Entity\GroupMemberList;
use App\Repository\ExpenseRepository;
use App\Repository\GroupMemberListRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class GroupMemberListManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public GroupMemberListRepository $groupMemberListRepository,
        public ExpenseRepository $expenseRepository
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return GroupMemberList[]
     */
    public function listByGroup(GroupMember $group): array
    {
        return $this->groupMemberListRepository->listMemberByGroup($group);
    }

    public function create(GroupMemberList $groupMemberList): void
    {
        $this->entityManager->persist($groupMemberList);
        $this->entityManager->flush();
    }

    public function update(GroupMemberList $groupMemberList): void
    {
        $this->entityManager->flush();
    }

    public function delete(GroupMemberList $groupMemberList): void
    {
        $this->entityManager->remove($groupMemberList);
        $this->entityManager->flush();
    }
}