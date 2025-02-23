<?php

namespace App\Manager;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Repository\LinkRegisterRepository;
use Doctrine\ORM\EntityManagerInterface;

class LinkRegisterManager
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LinkRegisterRepository $linkRegisterRepository
    )
    {
    }

    /**
     * @param User $user
     * @return LinkRegister[]
     */
    public function listByOrganization(User $user): array
    {
        return $this->linkRegisterRepository->listByOrganization($user);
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