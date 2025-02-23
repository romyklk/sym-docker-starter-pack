<?php

namespace App\Manager;

use App\Entity\LinkRegister;
use App\Entity\User;
use App\Enum\RoleEnum;
use App\Repository\LinkRegisterRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserRegisterManager
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private LinkRegisterRepository $linkRegisterRepository,
        private UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $userPasswordHasher,
    )
    {
    }

    public function create(User $user): void
    {
        $encodedPassword = $this->userPasswordHasher->hashPassword($user, $user->getPassword());
        $user->setPassword($encodedPassword);
        $user->setEnabled(false);
        $user->setRole(RoleEnum::ROLE_USER);
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }
}