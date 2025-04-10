<?php

namespace App\Manager;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Repository\LinkRegisterRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class LinkRegisterManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public LinkRegisterRepository $linkRegisterRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return LinkRegister[]
     */
    public function listByOrganization(User $user): array
    {
        return $this->linkRegisterRepository->listByOrganization($user);
    }

    /**
     * @param array<string, string> $filters
     *
     * @return LinkRegister[]
     */
    public function getFilteredLinks(User $user, array $filters = []): array
    {
        return $this->linkRegisterRepository->findFiltered($user, $filters);
    }

    public function create(LinkRegister $linkRegister): void
    {
        $linkRegister->setToken($this->generateToken());
        $this->entityManager->persist($linkRegister);
        $this->entityManager->flush();
    }

    public function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}
