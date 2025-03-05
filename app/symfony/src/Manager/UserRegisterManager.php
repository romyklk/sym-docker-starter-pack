<?php

namespace App\Manager;

use App\Entity\User;
use App\Enum\RoleEnum;
use App\Repository\UserRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserRegisterManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly UserPasswordHasherInterface $userPasswordHasher
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    public function create(User $user): void
    {
        $plainPassword = $user->getPassword();

        if (null === $plainPassword) {
            throw new \InvalidArgumentException('Password cannot be null');
        }

        $encodedPassword = $this->userPasswordHasher->hashPassword($user, $plainPassword);

        $user->setPassword($encodedPassword);
        $user->setEnabled(false);
        $user->setRole(RoleEnum::ROLE_USER);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}
