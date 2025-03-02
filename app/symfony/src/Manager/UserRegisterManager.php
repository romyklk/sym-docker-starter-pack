<?php

namespace App\Manager;

use App\Entity\User;
use App\Enum\RoleEnum;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserRegisterManager
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    ) {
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
