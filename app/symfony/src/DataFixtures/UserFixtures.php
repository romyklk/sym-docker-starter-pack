<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public const PASSWORD = 'password';

    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $users = [
            [
                'firstName' => 'John',
                'lastName' => 'Light',
                'username' => 'john@gmail.com',
                'role' => RoleEnum::ROLE_USER,
            ],
            [
                'firstName' => 'Jane',
                'lastName' => 'Doe',
                'username' => 'jane@gmail.com',
                'role' => RoleEnum::ROLE_USER,
            ],
        ];

        $password = $this->passwordHasher->hashPassword(new User(), self::PASSWORD);

        foreach ($users as $user) {
            $newUser = new User();
            $newUser->setFirstName($user['firstName']);
            $newUser->setLastName($user['lastName']);
            $newUser->setUsername($user['username']);
            $newUser->setRole(RoleEnum::ROLE_USER);
            $newUser->setGender(GenderEnum::MAN);
            $newUser->setEnabled(true);
            $newUser->setPicture('user.jpg');
            $newUser->setEmail($user['username']);
            $newUser->setPassword($password);
            $manager->persist($newUser);
        }

        $manager->flush();
    }
}
