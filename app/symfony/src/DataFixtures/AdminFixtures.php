<?php

namespace App\DataFixtures;

use App\Entity\Admin;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $password = $this->passwordHasher->hashPassword(new Admin(), 'password');
        $admin = new Admin();
        $admin->setFirstName('Johnson');
        $admin->setLastName('Peter');
        $admin->setUsername('admin@mail.com');
        $admin->setRole(RoleEnum::ROLE_SUPER_ADMIN);
        $admin->setGender(GenderEnum::MAN);
        $admin->setEnabled(true);
        $admin->setPicture('admin.jpg');
        $admin->setEmail('admin@mail.com');
        $admin->setPassword($password);
        $manager->persist($admin);
        $manager->flush();
    }
}


