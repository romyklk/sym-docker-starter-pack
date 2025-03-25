<?php

namespace App\Manager;

use App\Entity\Entite;
use App\Entity\GroupMember;
use App\Repository\GroupMemberRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class GroupMemberManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public GroupMemberRepository $groupMemberRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return GroupMember[]
     */
    public function listGroupByEntite(Entite $entity): array
    {
        return $this->groupMemberRepository->listGroupByEntite($entity);
    }

    public function create(GroupMember $groupMember): void
    {
        $this->entityManager->persist($groupMember);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'app.group_member.create.success');
    }

    public function delete(GroupMember $groupMember): void
    {
        $groupMember->setDeletedAt(new \DateTime());
        $this->entityManager->persist($groupMember);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'app.group_member.delete.success');
    }
}
