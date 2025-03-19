<?php

namespace App\DataFixtures;

use App\Entity\Budget;
use App\Entity\Entite;
use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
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
            [
                'firstName' => 'Marie',
                'lastName' => 'Martin',
                'username' => 'marie.martin@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '45 Rue de la Paix',
                'code_postal' => '75002',
                'city' => 'Paris',
                'phone' => '06 23 45 67 89',
            ],
            [
                'firstName' => 'Pierre',
                'lastName' => 'Dubois',
                'username' => 'pierre.dubois@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '78 Avenue des Champs-Élysées',
                'code_postal' => '75008',
                'city' => 'Paris',
                'phone' => '06 34 56 78 90',
            ],
            [
                'firstName' => 'Sophie',
                'lastName' => 'Bernard',
                'username' => 'sophie.bernard@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '12 Rue du Commerce',
                'code_postal' => '75015',
                'city' => 'Paris',
                'phone' => '06 45 67 89 01',
            ],
            [
                'firstName' => 'Lucas',
                'lastName' => 'Petit',
                'username' => 'lucas.petit@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '34 Boulevard Saint-Germain',
                'code_postal' => '75006',
                'city' => 'Paris',
                'phone' => '06 56 78 90 12',
            ],
            [
                'firstName' => 'Emma',
                'lastName' => 'Roux',
                'username' => 'emma.roux@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '56 Rue de Rivoli',
                'code_postal' => '75004',
                'city' => 'Paris',
                'phone' => '06 67 89 01 23',
            ],
            [
                'firstName' => 'Thomas',
                'lastName' => 'Moreau',
                'username' => 'thomas.moreau@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '89 Rue de Vaugirard',
                'code_postal' => '75015',
                'city' => 'Paris',
                'phone' => '06 78 90 12 34',
            ],
            [
                'firstName' => 'Léa',
                'lastName' => 'Simon',
                'username' => 'lea.simon@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '23 Avenue Montaigne',
                'code_postal' => '75008',
                'city' => 'Paris',
                'phone' => '06 89 01 23 45',
            ],
            [
                'firstName' => 'Hugo',
                'lastName' => 'Michel',
                'username' => 'hugo.michel@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '67 Rue Saint-Honoré',
                'code_postal' => '75001',
                'city' => 'Paris',
                'phone' => '06 90 12 34 56',
            ],
            [
                'firstName' => 'Chloé',
                'lastName' => 'Laurent',
                'username' => 'chloe.laurent@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '45 Boulevard Haussmann',
                'code_postal' => '75009',
                'city' => 'Paris',
                'phone' => '06 01 23 45 67',
            ],
            [
                'firstName' => 'Antoine',
                'lastName' => 'Lefebvre',
                'username' => 'antoine.lefebvre@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '12 Rue du Faubourg Saint-Honoré',
                'code_postal' => '75008',
                'city' => 'Paris',
                'phone' => '06 12 34 56 78',
            ],
            [
                'firstName' => 'Camille',
                'lastName' => 'Garcia',
                'username' => 'camille.garcia@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '78 Rue de la Roquette',
                'code_postal' => '75011',
                'city' => 'Paris',
                'phone' => '06 23 45 67 89',
            ],
            [
                'firstName' => 'Louis',
                'lastName' => 'David',
                'username' => 'louis.david@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '34 Rue des Martyrs',
                'code_postal' => '75009',
                'city' => 'Paris',
                'phone' => '06 34 56 78 90',
            ],
            [
                'firstName' => 'Julie',
                'lastName' => 'Bertrand',
                'username' => 'julie.bertrand@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '56 Avenue de la République',
                'code_postal' => '75011',
                'city' => 'Paris',
                'phone' => '06 45 67 89 01',
            ],
            [
                'firstName' => 'Gabriel',
                'lastName' => 'Morel',
                'username' => 'gabriel.morel@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '90 Rue de la Convention',
                'code_postal' => '75015',
                'city' => 'Paris',
                'phone' => '06 56 78 90 12',
            ],
            [
                'firstName' => 'Sarah',
                'lastName' => 'Fournier',
                'username' => 'sarah.fournier@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '23 Rue de Bretagne',
                'code_postal' => '75003',
                'city' => 'Paris',
                'phone' => '06 67 89 01 23',
            ],
            [
                'firstName' => 'Maxime',
                'lastName' => 'Girard',
                'username' => 'maxime.girard@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '67 Rue Oberkampf',
                'code_postal' => '75011',
                'city' => 'Paris',
                'phone' => '06 78 90 12 34',
            ],
            [
                'firstName' => 'Alice',
                'lastName' => 'Lambert',
                'username' => 'alice.lambert@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '89 Boulevard Voltaire',
                'code_postal' => '75011',
                'city' => 'Paris',
                'phone' => '06 89 01 23 45',
            ],
            [
                'firstName' => 'Paul',
                'lastName' => 'Bonnet',
                'username' => 'paul.bonnet@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '12 Rue de Charonne',
                'code_postal' => '75011',
                'city' => 'Paris',
                'phone' => '06 90 12 34 56',
            ],
            [
                'firstName' => 'Manon',
                'lastName' => 'Rousseau',
                'username' => 'manon.rousseau@gmail.com',
                'role' => RoleEnum::ROLE_USER,
                'address' => '45 Rue Saint-Antoine',
                'code_postal' => '75004',
                'city' => 'Paris',
                'phone' => '06 01 23 45 67',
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

        // Recuperer l'utilisateur John
        $johnUser = $manager->getRepository(User::class)->findOneBy(['username' => 'john@gmail.com']);

        // Budgets
        $budgets = [
            [
                'name' => 'Organisation de la fête de fin d\'année',
                'note' => 'Organisation de la fête de fin d\'année pour les enfants de l\'église',
                'amount' => 50000,
                'reference' => self::BUDGET_FETE_REFERENCE,
            ],
            [
                'name' => 'Réunion de prière hebdomadaire',
                'note' => 'Réunion de prière hebdomadaire pour les membres de l\'église',
                'amount' => 2000,
                'reference' => self::BUDGET_PRIERE_REFERENCE,
            ],
            [
                'name' => 'Célébration de Noël',
                'note' => 'Célébration de Noël avec une messe spéciale et des chants',
                'amount' => 30000,
                'reference' => self::BUDGET_NOEL_REFERENCE,
            ],
            [
                'name' => 'Baptême des enfants',
                'note' => 'Organisation des baptêmes pour les enfants de la communauté',
                'amount' => 15000,
            ],
            [
                'name' => 'Pèlerinage annuel',
                'note' => 'Organisation d\'un pèlerinage annuel pour les membres de l\'église',
                'amount' => 45000,
            ],
            [
                'name' => 'Collecte de fonds pour la mission',
                'note' => 'Collecte de fonds pour soutenir les missions à l\'étranger',
                'amount' => 10000,
            ],
            [
                'name' => 'Camp de jeunes',
                'note' => 'Organisation d\'un camp spirituel pour les jeunes de l\'église',
                'amount' => 25000,
            ],
            [
                'name' => 'Réunion de couples',
                'note' => 'Rencontre des couples pour des enseignements spirituels et des activités',
                'amount' => 8000,
            ],
            [
                'name' => 'Célébration de la Pâque',
                'note' => 'Célébration de la Pâque avec un repas et des activités communautaires',
                'amount' => 35000,
            ],
            [
                'name' => 'Concert de louange',
                'note' => 'Organisation d\'un concert de louange pour célébrer l\'unité de l\'église',
                'amount' => 20000,
            ],
            [
                'name' => 'Soirée de prière de guérison',
                'note' => 'Soirée de prière dédiée à la guérison et au réconfort spirituel',
                'amount' => 12000,
            ],
            [
                'name' => 'Conférence spirituelle',
                'note' => 'Conférence spirituelle annuelle avec des conférenciers invités',
                'amount' => 28000,
            ],
            [
                'name' => 'Distribution de nourriture aux démunis',
                'note' => 'Distribution de nourriture pour les personnes dans le besoin dans la communauté',
                'amount' => 15000,
            ],
            [
                'name' => 'Soirée de témoignages',
                'note' => 'Soirée où les membres partagent leurs témoignages de foi',
                'amount' => 5000,
            ],
            [
                'name' => 'Formation biblique pour les enfants',
                'note' => 'Organisation de cours bibliques pour enseigner aux enfants de l\'église',
                'amount' => 10000,
            ],
            [
                'name' => 'Retraite spirituelle pour les femmes',
                'note' => 'Retraite spirituelle pour les femmes afin de se ressourcer spirituellement',
                'amount' => 20000,
            ],
            [
                'name' => 'Fête de la Saint-Jean',
                'note' => 'Célébration de la fête de la Saint-Jean avec une messe et des festivités',
                'amount' => 18000,
            ],
            [
                'name' => 'Festival de la musique chrétienne',
                'note' => 'Festival de musique chrétienne avec des groupes locaux et internationaux',
                'amount' => 40000,
            ],
            [
                'name' => 'Célébration de la fête de l\'Ascension',
                'note' => 'Célébration de la fête de l\'Ascension avec des services de prière et des activités',
                'amount' => 22000,
            ],
            [
                'name' => 'Fête de la Saint-Valentin chrétienne',
                'note' => 'Célébration de la Saint-Valentin avec des activités pour couples et célibataires',
                'amount' => 10000,
            ],
            [
                'name' => 'Assemblée générale annuelle',
                'note' => 'Réunion annuelle pour faire le point sur les activités de l\'église et discuter des projets futurs',
                'amount' => 8000,
            ],
        ];

        foreach ($budgets as $index => $budgetData) {
            $budget = new Budget();
            $budget->setName($budgetData['name']);
            $budget->setNote($budgetData['note']);
            $budget->setAmount($budgetData['amount']);
            $budget->setEntity($johnUser->getEntite());
            $budget->setCreatedBy($johnUser);

            $manager->persist($budget);

            // Ajouter une référence numérotée pour tous les budgets
            $this->addReference('budget-'.$index, $budget);

            // Ajouter une référence spécifique pour les budgets principaux
            if (isset($budgetData['reference'])) {
                $this->addReference($budgetData['reference'], $budget);
            }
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
