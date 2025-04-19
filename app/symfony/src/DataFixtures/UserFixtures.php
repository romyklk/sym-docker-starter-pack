<?php

namespace App\DataFixtures;

use App\Entity\Entite;
use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const PASSWORD = 'password';

    // Définir les constantes pour les références des budgets
    public const BUDGET_FETE_REFERENCE = 'budget-fete';
    public const BUDGET_PRIERE_REFERENCE = 'budget-priere';
    public const BUDGET_NOEL_REFERENCE = 'budget-noel';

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
                'address' => '123 Main St',
                'code_postal' => '75001',
                'city' => 'Paris',
                'phone' => '06 12 34 56 78',
            ],
            [
                'firstName' => 'Jane',
                'lastName' => 'Doe',
                'username' => 'jane@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '123 Main St',
                'code_postal' => '75001',
                'city' => 'Paris',
                'phone' => '06 12 34 56 78',
            ],
        ];

        $password = $this->passwordHasher->hashPassword(new User(), self::PASSWORD);

        foreach ($users as $index => $user) {
            // Randomize the gender
            $gender = 0 === rand(0, 1) ? GenderEnum::MAN : GenderEnum::WOMAN;

            $newUser = new User();
            $newUser->setFirstName($user['firstName']);
            $newUser->setLastName($user['lastName']);
            $newUser->setUsername($user['username']);
            $newUser->setRole(RoleEnum::ROLE_USER);
            $newUser->setGender($gender);
            $newUser->setEnabled(true);
            $newUser->setEmail($user['username']);
            $newUser->setPassword($password);
            $newUser->setAddress($user['address']);
            $newUser->setCodePostal($user['code_postal']);
            $newUser->setCity($user['city']);
            $newUser->setPhone($user['phone']);

            // Assign entity to user (cycling through available entities)
            $entityReference = $this->getReference(
                'entite-'.(($index % 3) + 1),
                Entite::class
            );
            $newUser->setEntite($entityReference);

            $manager->persist($newUser);

            // Ajouter une référence spécifique pour John
            if ('john@gmail.com' === $user['username']) {
                $this->addReference('user-john', $newUser);
            }

            // Ajouter une référence numérotée pour tous les utilisateurs
            $this->addReference('user-'.$index, $newUser);
        }
        $manager->flush();

        // Créer 100 user avec faker

        for ($i = 0; $i < 100; ++$i) {
            $faker = Factory::create('fr_FR');
            $newUser = new User();
            $newUser->setFirstName($faker->firstName());
            $newUser->setLastName($faker->lastName());
            $newUser->setUsername($faker->email());
            $newUser->setRole(RoleEnum::ROLE_USER);
            $newUser->setGender($faker->randomElement([GenderEnum::MAN, GenderEnum::WOMAN]));
            $newUser->setEnabled(1 === rand(0, 1));
            $newUser->setEmail($faker->email());
            $newUser->setPassword($this->passwordHasher->hashPassword($newUser, self::PASSWORD));
            $newUser->setAddress($faker->address());
            $newUser->setCodePostal($faker->postcode());
            $newUser->setCity($faker->city());
            $newUser->setPhone($faker->phoneNumber());

            $entityReference = $this->getReference(
                'entite-'.(($i % 3) + 1),
                Entite::class
            );
            $newUser->setEntite($entityReference);

            $manager->persist($newUser);
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EntiteFixtures::class,
        ];
    }
}
