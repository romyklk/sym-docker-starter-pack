<?php

namespace App\DataFixtures;

use App\Entity\Budget;
use App\Entity\CategoryFonction;
use App\Entity\Donation;
use App\Entity\Entite;
use App\Entity\TypeDonation;
use App\Entity\User;
use App\Entity\Worship;
use App\Enum\GenderEnum;
use App\Enum\OperationTypeEnum;
use App\Enum\RoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const PASSWORD = 'password';

    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $this->createTypeDonations($manager);
        $allUsers = $this->createUsers($manager, $faker);
        $allWorships = $this->createWorships($manager, $faker, $allUsers);
        $this->createBudgetsAndDonations($manager, $faker, $allUsers, $allWorships);

        $manager->flush();
    }

    private function createTypeDonations(ObjectManager $manager): void
    {
        $types = ['Dîme', 'Offrande', 'Don spécial', 'Action de grâce', 'Projet'];
        foreach ($types as $name) {
            $type = new TypeDonation();
            $type->setName($name);
            $manager->persist($type);
        }
        $manager->flush();
    }

    /**
     * @param Generator $faker
     *
     * @return array<User>
     */
    private function createUsers(ObjectManager $manager, $faker): array
    {
        $password = $this->passwordHasher->hashPassword(new User(), self::PASSWORD);
        $allUsers = [];

        // Utilisateurs spécifiques
        $specificUsers = [
            ['John', 'Light', 'john@gmail.com'],
            ['Jane', 'Doe', 'jane@gmail.com'],
        ];

        foreach ($specificUsers as $index => [$firstName, $lastName, $email]) {
            $user = $this->createUser($faker, $firstName, $lastName, $email, $password, $index);
            $manager->persist($user);
            $allUsers[] = $user;
        }

        // 77 utilisateurs générés
        for ($i = 0; $i < 77; ++$i) {
            $user = $this->createUser($faker, null, null, null, null, $i);
            $manager->persist($user);
            $allUsers[] = $user;
        }

        $manager->flush();

        return $allUsers;
    }

    /**
     * @param Generator $faker
     */
    private function createUser($faker, ?string $firstName = null, ?string $lastName = null, ?string $email = null, ?string $password = null, int $index = 0): User
    {
        $user = new User();
        $user->setFirstName($firstName ?? $faker->firstName());
        $user->setLastName($lastName ?? $faker->lastName());
        $user->setUsername($email ?? $faker->email());
        $user->setRole(RoleEnum::ROLE_USER);
        $user->setGender($faker->randomElement([GenderEnum::MAN, GenderEnum::WOMAN]));
        $user->setEnabled($firstName ? true : (bool) rand(0, 1));
        $user->setEmail($email ?? $faker->email());
        $user->setPassword($password ?? $this->passwordHasher->hashPassword($user, self::PASSWORD));
        $user->setAddress($faker->address());
        $user->setCodePostal($faker->postcode());
        $user->setCity($faker->city());
        $user->setPhone($faker->phoneNumber());

        $entityRef = $this->getReference('entite-' . (($index % 3) + 1), Entite::class);
        $user->setEntite($entityRef);

        return $user;
    }

    /**
     * @param Generator   $faker
     * @param array<User> $allUsers
     *
     * @return array<Worship>
     */
    private function createWorships(ObjectManager $manager, $faker, array $allUsers): array
    {
        $allWorships = [];
        $entities = $manager->getRepository(Entite::class)->findAll();

        foreach ($entities as $entity) {
            $entityUsers = array_filter($allUsers, fn($user) => $user->getEntite() === $entity);
            if (empty($entityUsers)) {
                continue;
            }

            // Créer des cultes sur 12 mois jusqu'à fin juillet 2025
            $startDate = new \DateTimeImmutable('-12 months');
            $currentDate = $startDate;
            $endDate = new \DateTimeImmutable('2025-07-31');

            while ($currentDate <= $endDate) {
                for ($i = 0; $i < $faker->numberBetween(2, 4); ++$i) {
                    $worship = $this->createSingleWorship($faker, $currentDate, $entityUsers, $entity, $i);
                    if ($worship->getStartDate() > $endDate) {
                        break;
                    }

                    $manager->persist($worship);
                    $allWorships[] = $worship;
                }
                $currentDate = $currentDate->modify('first day of next month');
            }
        }

        $manager->flush();

        return $allWorships;
    }

    /**
     * @param Generator   $faker
     * @param array<User> $entityUsers
     * @param Entite      $entity
     */
    private function createSingleWorship($faker, \DateTimeImmutable $baseDate, array $entityUsers, $entity, int $offset): Worship
    {
        $worship = new Worship();

        $dayOffset = $offset * 7 + $faker->numberBetween(0, 6);
        $worshipDate = $baseDate->modify('+' . $dayOffset . ' days');

        $worship->setName($faker->randomElement(['Culte du dimanche', 'Service matinal', 'Culte d\'adoration', 'Service du soir', 'Culte de prière']));
        $worship->setSubtitle($faker->optional(0.7)->sentence(3));
        $worship->setStartDate($worshipDate->setTime(10, 0));
        $worship->setEndDate($worshipDate->setTime(12, 0));
        $worship->setDescription($faker->optional(0.6)->paragraph());
        $worship->setTheme($faker->optional(0.8)->randomElement(['L\'amour de Dieu', 'La foi', 'L\'espérance', 'La grâce', 'Le pardon']));
        $worship->setSubtheme($faker->optional(0.5)->sentence(4));
        $worship->setSpeaker($faker->optional(0.9)->name());
        $worship->setLeader($faker->optional(0.8)->name());
        $worship->setEstimatedMembers($faker->numberBetween(20, 150));
        $worship->setCreatedBy($faker->randomElement($entityUsers));
        $worship->setEntity($entity);

        return $worship;
    }

    /**
     * @param Generator      $faker
     * @param array<User>    $allUsers
     * @param array<Worship> $allWorships
     */
    private function createBudgetsAndDonations(ObjectManager $manager, $faker, array $allUsers, array $allWorships): void
    {
        // Budgets historiques + mois courant
        $this->createBudgetsForPeriod($manager, $faker, $allUsers, '-2 months', 'now', false);
        $this->createBudgetsForPeriod($manager, $faker, $allUsers, '2025-07-01', '2025-07-31', true);

        // Donations historiques
        $this->createDonationsForWorships($manager, $faker, $allWorships, false);

        // Donations spécifiques pour juillet 2025 (mois courant)
        $this->createJuly2025Donations($manager, $faker, $allWorships);

        $manager->flush();
    }

    /**
     * @param Generator   $faker
     * @param array<User> $allUsers
     */
    private function createBudgetsForPeriod(ObjectManager $manager, $faker, array $allUsers, string $start, string $end, bool $isCurrentMonth): void
    {
        $entities = $manager->getRepository(Entite::class)->findAll();
        $categories = $manager->getRepository(CategoryFonction::class)->findAll();

        foreach ($entities as $entity) {
            $entityUsers = array_filter($allUsers, fn($user) => $user->getEntite() === $entity);
            if (empty($entityUsers)) {
                continue;
            }

            $count = $isCurrentMonth ? 10 : $faker->numberBetween(1, 10);
            for ($i = 0; $i < $count; ++$i) {
                $budget = $this->createSingleBudget($faker, $entity, $entityUsers, $categories, $isCurrentMonth);
                $manager->persist($budget);
            }
        }
    }

    /**
     * @param Generator               $faker
     * @param Entite                  $entity
     * @param array<User>             $entityUsers
     * @param array<CategoryFonction> $categories
     */
    private function createSingleBudget($faker, $entity, array $entityUsers, array $categories, bool $isCurrentMonth): Budget
    {
        $budget = new Budget();

        $names = $isCurrentMonth
            ? ['Budget urgent - Juillet 2025', 'Réparations d\'urgence', 'Événement d\'été', 'Climatisation église']
            : ['Budget mensuel', 'Frais généraux', 'Événement spécial', 'Maintenance église', 'Activités jeunesse'];

        $budget->setName($faker->randomElement($names));
        $budget->setAmount($faker->randomFloat(2, $isCurrentMonth ? 1000 : 500, $isCurrentMonth ? 15000 : 10000));
        $budget->setNote($faker->optional(0.4)->sentence());
        $budget->setEntity($entity);
        $budget->setFavorite($faker->boolean($isCurrentMonth ? 30 : 20));
        $budget->setCreatedBy($faker->randomElement($entityUsers));

        if (!empty($categories)) {
            $budget->setCategoryFonction($faker->optional(0.7)->randomElement($categories));
        }

        $date = $isCurrentMonth
            ? (new \DateTimeImmutable('2025-07-01'))->modify('+' . $faker->numberBetween(1, 31) . ' days')
            : $faker->dateTimeBetween('-2 months', 'now');

        $budget->setCreatedAt($date instanceof \DateTime ? \DateTimeImmutable::createFromMutable($date) : $date);
        $budget->setUpdatedAt($budget->getCreatedAt());

        return $budget;
    }

    /**
     * @param Generator      $faker
     * @param array<Worship> $allWorships
     */
    private function createDonationsForWorships(ObjectManager $manager, $faker, array $allWorships, bool $currentMonthOnly): void
    {
        $typeDonations = $manager->getRepository(TypeDonation::class)->findAll();
        if (empty($typeDonations)) {
            return;
        }

        $worshipsToUse = $currentMonthOnly
            ? array_filter($allWorships, fn($w) => '2025-07' === $w->getStartDate()?->format('Y-m'))
            : $allWorships;

        if (empty($worshipsToUse) && $currentMonthOnly) {
            $worshipsToUse = array_slice($allWorships, -5);
        }

        foreach ($worshipsToUse as $worship) {
            $count = $currentMonthOnly ? $faker->numberBetween(1, 3) : $faker->numberBetween(2, 30);
            for ($i = 0; $i < $count; ++$i) {
                $donation = $this->createSingleDonation($faker, $worship, $typeDonations, $currentMonthOnly);
                $manager->persist($donation);
            }
        }

        // Donations supplémentaires pour le mois courant
        if ($currentMonthOnly) {
            for ($i = 0; $i < 10; ++$i) {
                $worship = $faker->randomElement($worshipsToUse);
                $donation = $this->createSingleDonation($faker, $worship, $typeDonations, true);
                $manager->persist($donation);
            }
        }
    }

    /**
     * @param Generator      $faker
     * @param array<Worship> $allWorships
     */
    private function createJuly2025Donations(ObjectManager $manager, $faker, array $allWorships): void
    {
        $typeDonations = $manager->getRepository(TypeDonation::class)->findAll();
        if (empty($typeDonations)) {
            return;
        }

        // Filtrer les cultes de juillet 2025
        $july2025Worships = array_filter($allWorships, function ($worship) {
            $worshipDate = $worship->getStartDate();

            return $worshipDate && '2025-07' === $worshipDate->format('Y-m');
        });

        if (empty($july2025Worships)) {
            echo "⚠️  Aucun culte trouvé pour juillet 2025\n";

            return;
        }

        echo '✅ Trouvé ' . count($july2025Worships) . " cultes pour juillet 2025\n";

        // Créer 50 donations pour juillet 2025 avec des dates explicites
        for ($i = 0; $i < 50; ++$i) {
            $worship = $faker->randomElement($july2025Worships);
            $donation = $this->createSingleDonation($faker, $worship, $typeDonations, true);

            // Forcer explicitement la date de donation en juillet 2025
            $julyDay = $faker->numberBetween(1, 31);
            $julyDate = new \DateTimeImmutable("2025-07-{$julyDay}");
            $donation->setDateDonation($julyDate);
            $donation->setCreatedAt($julyDate);
            $donation->setUpdatedAt($julyDate);

            $manager->persist($donation);
        }

        echo "✅ Création de 50 donations pour juillet 2025\n";
    }

    /**
     * @param Generator           $faker
     * @param array<TypeDonation> $typeDonations
     */
    private function createSingleDonation($faker, Worship $worship, array $typeDonations, bool $isCurrentMonth): Donation
    {
        $donation = new Donation();
        $type = $faker->randomElement($typeDonations);

        $donation->setTypeDonation($type);
        $donation->setName($this->getDonationName($faker, $type->getName(), $worship, $isCurrentMonth));
        $donation->setAmount($this->getDonationAmount($faker, $type->getName(), $isCurrentMonth));
        $donation->setWorship($worship);
        $donation->setTypeOperation($faker->randomElement(OperationTypeEnum::cases()));
        $donation->setNote($faker->optional(0.3)->sentence());

        $date = $isCurrentMonth
            ? (new \DateTimeImmutable('2025-07-01'))->modify('+' . $faker->numberBetween(1, 31) . ' days')
            : ($worship->getStartDate() ?? new \DateTimeImmutable())->modify($faker->randomElement([0, 1, -1]) . ' days');

        $donation->setDateDonation($date);
        $donation->setCreatedAt($date);
        $donation->setUpdatedAt($date);

        return $donation;
    }

    /**
     * @param Generator $faker
     */
    private function getDonationName($faker, string $typeName, Worship $worship, bool $isCurrentMonth): string
    {
        $suffix = $isCurrentMonth ? ' - Juillet 2025' : '';

        return match ($typeName) {
            'Dîme' => 'Dîme du ' . ($worship->getStartDate()?->format('d/m/Y') ?? 'dimanche') . $suffix,
            'Offrande' => 'Offrande ' . $faker->randomElement(['du matin', 'du soir', 'spéciale']) . $suffix,
            'Don spécial' => 'Don spécial' . $suffix,
            'Action de grâce' => 'Action de grâce' . $suffix,
            'Projet' => 'Projet' . $suffix,
            default => 'Don' . $suffix,
        };
    }

    /**
     * @param Generator $faker
     */
    private function getDonationAmount($faker, string $typeName, bool $isCurrentMonth): float
    {
        $multiplier = $isCurrentMonth ? 1.5 : 1;

        return match ($typeName) {
            'Dîme' => $faker->randomFloat(2, 20 * $multiplier, 500 * $multiplier),
            'Offrande' => $faker->randomFloat(2, 5 * $multiplier, 200 * $multiplier),
            'Don spécial' => $faker->randomFloat(2, 50 * $multiplier, 1000 * $multiplier),
            'Action de grâce' => $faker->randomFloat(2, 10 * $multiplier, 300 * $multiplier),
            'Projet' => $faker->randomFloat(2, 100 * $multiplier, 2000 * $multiplier),
            default => $faker->randomFloat(2, 10 * $multiplier, 200 * $multiplier),
        };
    }

    public function getDependencies(): array
    {
        return [
            EntiteFixtures::class,
        ];
    }
}
