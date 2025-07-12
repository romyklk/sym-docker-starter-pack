<?php

namespace App\DataFixtures;

use App\Entity\Availability;
use App\Entity\Budget;
use App\Entity\CategoryFonction;
use App\Entity\Donation;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\TypeDonation;
use App\Entity\User;
use App\Entity\Worship;
use App\Enum\GenderEnum;
use App\Enum\MeetingModeEnum;
use App\Enum\MeetingStatusEnum;
use App\Enum\MeetingTypeEnum;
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

    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $this->createTypeDonations($manager);
        $allUsers = $this->createUsers($manager, $faker);
        $allWorships = $this->createWorships($manager, $faker, $allUsers);
        $this->createBudgetsAndDonations($manager, $faker, $allUsers, $allWorships);

        // Création des availabilities et meetings
        $allAvailabilities = $this->createAvailabilities($manager, $faker, $allUsers);
        $this->createMeetings($manager, $faker, $allUsers, $allAvailabilities);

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

        $entityRef = $this->getReference('entite-'.(($index % 3) + 1), Entite::class);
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
            $entityUsers = array_filter($allUsers, fn ($user) => $user->getEntite() === $entity);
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
        $worshipDate = $baseDate->modify('+'.$dayOffset.' days');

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
        // Données historiques depuis 2019
        $this->createHistoricalData($manager, $faker, $allUsers, $allWorships);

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
            $entityUsers = array_filter($allUsers, fn ($user) => $user->getEntite() === $entity);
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
        // Assurer des montants réalistes et non nuls
        $minAmount = $isCurrentMonth ? 1000 : 500;
        $maxAmount = $isCurrentMonth ? 15000 : 10000;
        $budget->setAmount(round($faker->numberBetween($minAmount, $maxAmount), 2));
        $budget->setNote($faker->optional(0.4)->sentence());
        $budget->setEntity($entity);
        $budget->setFavorite($faker->boolean($isCurrentMonth ? 30 : 20));
        $budget->setCreatedBy($faker->randomElement($entityUsers));

        if (!empty($categories)) {
            $budget->setCategoryFonction($faker->optional(0.7)->randomElement($categories));
        }

        $date = $isCurrentMonth
            ? (new \DateTimeImmutable('2025-07-01'))->modify('+'.$faker->numberBetween(1, 31).' days')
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
            ? array_filter($allWorships, fn ($w) => '2025-07' === $w->getStartDate()?->format('Y-m'))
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

        echo '✅ Trouvé '.count($july2025Worships)." cultes pour juillet 2025\n";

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
        $donation->setEntite($worship->getEntity()); // Associer la donation à l'entité du culte
        $donation->setTypeOperation($faker->randomElement(OperationTypeEnum::cases()));
        $donation->setNote($faker->optional(0.3)->sentence());

        $date = $isCurrentMonth
            ? (new \DateTimeImmutable('2025-07-01'))->modify('+'.$faker->numberBetween(1, 31).' days')
            : ($worship->getStartDate() ?? new \DateTimeImmutable())->modify($faker->randomElement([0, 1, -1]).' days');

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
            'Dîme' => 'Dîme du '.($worship->getStartDate()?->format('d/m/Y') ?? 'dimanche').$suffix,
            'Offrande' => 'Offrande '.$faker->randomElement(['du matin', 'du soir', 'spéciale']).$suffix,
            'Don spécial' => 'Don spécial'.$suffix,
            'Action de grâce' => 'Action de grâce'.$suffix,
            'Projet' => 'Projet'.$suffix,
            default => 'Don'.$suffix,
        };
    }

    /**
     * @param Generator $faker
     */
    private function getDonationAmount($faker, string $typeName, bool $isCurrentMonth): float
    {
        $multiplier = $isCurrentMonth ? 1.5 : 1;

        $amount = match ($typeName) {
            'Dîme' => $faker->numberBetween(20 * $multiplier, 500 * $multiplier),
            'Offrande' => $faker->numberBetween(5 * $multiplier, 200 * $multiplier),
            'Don spécial' => $faker->numberBetween(50 * $multiplier, 1000 * $multiplier),
            'Action de grâce' => $faker->numberBetween(10 * $multiplier, 300 * $multiplier),
            'Projet' => $faker->numberBetween(100 * $multiplier, 2000 * $multiplier),
            default => $faker->numberBetween(10 * $multiplier, 200 * $multiplier),
        };

        return round($amount, 2);
    }

    public function getDependencies(): array
    {
        return [
            EntiteFixtures::class,
        ];
    }

    /**
     * Crée des données historiques depuis 2019 : 5 donations et 3 budgets par mois pour chaque entité.
     *
     * @param Generator      $faker
     * @param array<User>    $allUsers
     * @param array<Worship> $allWorships
     */
    private function createHistoricalData(ObjectManager $manager, $faker, array $allUsers, array $allWorships): void
    {
        $entities = $manager->getRepository(Entite::class)->findAll();
        $typeDonations = $manager->getRepository(TypeDonation::class)->findAll();
        $categories = $manager->getRepository(CategoryFonction::class)->findAll();

        if (empty($entities) || empty($typeDonations)) {
            return;
        }

        // Période de 2019 à aujourd'hui
        $startDate = new \DateTimeImmutable('2019-01-01');
        $endDate = new \DateTimeImmutable('now');

        $currentDate = $startDate;

        echo "🚀 Génération des données historiques depuis 2019...\n";

        while ($currentDate <= $endDate) {
            $currentYear = (int) $currentDate->format('Y');
            $currentMonth = (int) $currentDate->format('m');

            // Afficher le progrès
            if (1 === $currentMonth) {
                echo "📅 Génération des données pour l'année {$currentYear}...\n";
            }

            foreach ($entities as $entity) {
                // Récupérer les utilisateurs de cette entité
                $entityUsers = array_filter($allUsers, fn ($user) => $user->getEntite() === $entity);
                if (empty($entityUsers)) {
                    continue;
                }

                // Récupérer les cultes de cette entité pour ce mois
                $entityWorships = array_filter($allWorships, function ($worship) use ($entity, $currentYear, $currentMonth) {
                    return $worship->getEntity() === $entity
                        && $worship->getStartDate()
                        && (int) $worship->getStartDate()->format('Y') === $currentYear
                        && (int) $worship->getStartDate()->format('m') === $currentMonth;
                });

                // Si pas de cultes pour ce mois, en créer un
                if (empty($entityWorships)) {
                    $worship = $this->createHistoricalWorship($faker, $currentDate, $entityUsers, $entity);
                    $manager->persist($worship);
                    $entityWorships = [$worship];
                }

                // Créer 5 donations par mois
                for ($i = 0; $i < 5; ++$i) {
                    $donation = $this->createHistoricalDonation($faker, $currentDate, $entityWorships, $typeDonations);
                    $manager->persist($donation);
                }

                // Créer 3 budgets par mois
                for ($i = 0; $i < 3; ++$i) {
                    $budget = $this->createHistoricalBudget($faker, $currentDate, $entity, $entityUsers, $categories);
                    $manager->persist($budget);
                }
            }

            // Passer au mois suivant
            $currentDate = $currentDate->modify('first day of next month');
        }

        echo "✅ Données historiques générées avec succès !\n";
        $manager->flush();
    }

    /**
     * Crée un culte historique pour un mois donné.
     *
     * @param Generator   $faker
     * @param array<User> $entityUsers
     * @param Entite      $entity
     */
    private function createHistoricalWorship($faker, \DateTimeImmutable $monthDate, array $entityUsers, $entity): Worship
    {
        $worship = new Worship();

        // Date aléatoire dans le mois
        $day = $faker->numberBetween(1, (int) $monthDate->format('t'));
        $worshipDate = $monthDate->setDate((int) $monthDate->format('Y'), (int) $monthDate->format('m'), $day);

        $worship->setName($faker->randomElement(['Culte du dimanche', 'Service matinal', 'Culte d\'adoration']));
        $worship->setStartDate($worshipDate->setTime(10, 0));
        $worship->setEndDate($worshipDate->setTime(12, 0));
        $worship->setEstimatedMembers($faker->numberBetween(20, 100));
        $worship->setCreatedBy($faker->randomElement($entityUsers));
        $worship->setEntity($entity);
        $worship->setCreatedAt($worshipDate);
        $worship->setUpdatedAt($worshipDate);

        return $worship;
    }

    /**
     * Crée une donation historique.
     *
     * @param Generator           $faker
     * @param array<Worship>      $entityWorships
     * @param array<TypeDonation> $typeDonations
     */
    private function createHistoricalDonation($faker, \DateTimeImmutable $monthDate, array $entityWorships, array $typeDonations): Donation
    {
        $donation = new Donation();
        $type = $faker->randomElement($typeDonations);
        $worship = $faker->randomElement($entityWorships);

        // Date aléatoire dans le mois
        $day = $faker->numberBetween(1, (int) $monthDate->format('t'));
        $donationDate = $monthDate->setDate((int) $monthDate->format('Y'), (int) $monthDate->format('m'), $day);

        $donation->setTypeDonation($type);
        $donation->setName($this->getHistoricalDonationName($faker, $type->getName(), $donationDate));
        $donation->setAmount($this->getHistoricalDonationAmount($faker, $type->getName()));
        $donation->setWorship($worship);
        $donation->setEntite($worship->getEntity());
        $donation->setTypeOperation($faker->randomElement(OperationTypeEnum::cases()));
        $donation->setDateDonation($donationDate);
        $donation->setCreatedAt($donationDate);
        $donation->setUpdatedAt($donationDate);

        return $donation;
    }

    /**
     * Crée un budget historique.
     *
     * @param Generator               $faker
     * @param Entite                  $entity
     * @param array<User>             $entityUsers
     * @param array<CategoryFonction> $categories
     */
    private function createHistoricalBudget($faker, \DateTimeImmutable $monthDate, $entity, array $entityUsers, array $categories): Budget
    {
        $budget = new Budget();

        // Date aléatoire dans le mois
        $day = $faker->numberBetween(1, (int) $monthDate->format('t'));
        $budgetDate = $monthDate->setDate((int) $monthDate->format('Y'), (int) $monthDate->format('m'), $day);

        $budget->setName($this->getHistoricalBudgetName($faker, $monthDate));
        // Assurer des montants réalistes et non nuls pour les budgets historiques
        $budget->setAmount(round($faker->numberBetween(500, 8000), 2));
        $budget->setNote($faker->optional(0.4)->sentence());
        $budget->setEntity($entity);
        $budget->setFavorite($faker->boolean(15));
        $budget->setCreatedBy($faker->randomElement($entityUsers));
        $budget->setCreatedAt($budgetDate);
        $budget->setUpdatedAt($budgetDate);

        if (!empty($categories)) {
            $budget->setCategoryFonction($faker->optional(0.6)->randomElement($categories));
        }

        return $budget;
    }

    /**
     * Génère un nom de donation historique.
     *
     * @param Generator $faker
     */
    private function getHistoricalDonationName($faker, string $typeName, \DateTimeImmutable $date): string
    {
        $monthYear = $date->format('m/Y');

        return match ($typeName) {
            'Dîme' => "Dîme {$monthYear}",
            'Offrande' => 'Offrande '.$faker->randomElement(['dominicale', 'spéciale', 'de reconnaissance'])." {$monthYear}",
            'Don spécial' => "Don spécial {$monthYear}",
            'Action de grâce' => "Action de grâce {$monthYear}",
            'Projet' => "Projet {$monthYear}",
            default => "Don {$monthYear}",
        };
    }

    /**
     * Génère un montant de donation historique.
     *
     * @param Generator $faker
     */
    private function getHistoricalDonationAmount($faker, string $typeName): float
    {
        $amount = match ($typeName) {
            'Dîme' => $faker->numberBetween(30, 400),
            'Offrande' => $faker->numberBetween(10, 150),
            'Don spécial' => $faker->numberBetween(50, 800),
            'Action de grâce' => $faker->numberBetween(20, 250),
            'Projet' => $faker->numberBetween(100, 1500),
            default => $faker->numberBetween(15, 200),
        };

        return round($amount, 2);
    }

    /**
     * Génère un nom de budget historique.
     *
     * @param Generator $faker
     */
    private function getHistoricalBudgetName($faker, \DateTimeImmutable $date): string
    {
        $monthYear = $date->format('m/Y');

        $names = [
            "Budget général {$monthYear}",
            "Frais de fonctionnement {$monthYear}",
            "Activités {$monthYear}",
            "Maintenance {$monthYear}",
            "Événements {$monthYear}",
            "Projets {$monthYear}",
        ];

        return $faker->randomElement($names);
    }

    /**
     * Crée 20 fixtures d'Availability.
     *
     * @param Generator   $faker
     * @param array<User> $allUsers
     *
     * @return array<Availability>
     */
    private function createAvailabilities(ObjectManager $manager, $faker, array $allUsers): array
    {
        $allAvailabilities = [];
        $entities = $manager->getRepository(Entite::class)->findAll();
        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8', '#F7DC6F'];

        $availabilityTypes = [
            'Rendez-vous pastoral',
            'Consultation spirituelle',
            'Entretien pré-mariage',
            'Counseling familial',
            'Prière individuelle',
            'Formation biblique',
            'Accompagnement personnel',
            'Session de témoignage',
        ];

        for ($i = 0; $i < 20; ++$i) {
            $entity = $faker->randomElement($entities);
            $entityUsers = array_filter($allUsers, fn ($user) => $user->getEntite() === $entity);

            if (empty($entityUsers)) {
                continue;
            }

            $availability = new Availability();
            $availability->setName($faker->randomElement($availabilityTypes));
            $availability->setColor($faker->randomElement($colors));
            $availability->setMaxMeeting($faker->numberBetween(1, 5));
            $availability->setDescription($faker->optional(0.7)->sentence());

            // Dates dans les 30 prochains jours
            $startDate = $faker->dateTimeBetween('now', '+30 days');
            $endDate = $faker->dateTimeBetween($startDate, $startDate->format('Y-m-d').' +7 days');

            $availability->setDateStart(\DateTimeImmutable::createFromMutable($startDate));
            $availability->setDateEnd(\DateTimeImmutable::createFromMutable($endDate));
            $availability->setEntite($entity);
            $availability->setCreatedBy($faker->randomElement($entityUsers));
            $availability->setMember($faker->randomElement($entityUsers));

            $manager->persist($availability);
            $allAvailabilities[] = $availability;
        }

        $manager->flush();

        return $allAvailabilities;
    }

    /**
     * Crée 20 fixtures de Meeting.
     *
     * @param Generator           $faker
     * @param array<User>         $allUsers
     * @param array<Availability> $allAvailabilities
     */
    private function createMeetings(ObjectManager $manager, $faker, array $allUsers, array $allAvailabilities): void
    {
        $entities = $manager->getRepository(Entite::class)->findAll();

        $subjects = [
            'Consultation spirituelle',
            'Préparation au baptême',
            'Counseling de couple',
            'Guidance parentale',
            'Soutien en période difficile',
            'Préparation au mariage',
            'Accompagnement deuil',
            'Formation discipleship',
            'Prière de guérison',
            'Orientation vocationnelle',
        ];

        for ($i = 0; $i < 20; ++$i) {
            $entity = $faker->randomElement($entities);
            $entityUsers = array_filter($allUsers, fn ($user) => $user->getEntite() === $entity);

            if (empty($entityUsers)) {
                continue;
            }

            $meeting = new Meeting();

            // Assignation aléatoire : soit membre existant, soit externe
            if ($faker->boolean(70)) {
                // Membre existant
                $user = $faker->randomElement($entityUsers);
                $meeting->setMember($user);
                $meeting->setFirstName($user->getFirstName());
                $meeting->setLastName($user->getLastName());
                $meeting->setEmail($user->getEmail());
                $meeting->setPhone($user->getPhone());
                $meeting->setGender($user->getGender());
            } else {
                // Personne externe
                $meeting->setFirstName($faker->firstName());
                $meeting->setLastName($faker->lastName());
                $meeting->setEmail($faker->email());
                $meeting->setPhone($faker->phoneNumber());
                $meeting->setGender($faker->randomElement([GenderEnum::MAN, GenderEnum::WOMAN]));
            }

            $meeting->setEntite($entity);
            $meeting->setSubject($faker->randomElement($subjects));
            $meeting->setDescription($faker->optional(0.8)->paragraph());
            $meeting->setNumberOfPeople($faker->numberBetween(1, 4));

            // Assurer une répartition équilibrée des statuts avec plus de CONFIRMED
            $statusChoices = [];
            // 40% CONFIRMED
            for ($j = 0; $j < 40; ++$j) {
                $statusChoices[] = MeetingStatusEnum::CONFIRMED;
            }
            // 25% PENDING
            for ($j = 0; $j < 25; ++$j) {
                $statusChoices[] = MeetingStatusEnum::PENDING;
            }
            // 15% IN_PROGRESS
            for ($j = 0; $j < 15; ++$j) {
                $statusChoices[] = MeetingStatusEnum::IN_PROGRESS;
            }
            // 15% ARCHIVED
            for ($j = 0; $j < 15; ++$j) {
                $statusChoices[] = MeetingStatusEnum::ARCHIVED;
            }
            // 5% CANCELED
            for ($j = 0; $j < 5; ++$j) {
                $statusChoices[] = MeetingStatusEnum::CANCELED;
            }

            $meeting->setStatus($faker->randomElement($statusChoices));
            $meeting->setMode($faker->randomElement(MeetingModeEnum::cases()));
            $meeting->setType($faker->randomElement(MeetingTypeEnum::cases()));

            // Association avec des availabilities (0 à 3 availabilities par meeting)
            $numAvailabilities = $faker->numberBetween(0, min(3, count($allAvailabilities)));
            $selectedAvailabilities = $faker->randomElements($allAvailabilities, $numAvailabilities);

            foreach ($selectedAvailabilities as $availability) {
                $meeting->addAvailability($availability);
            }

            $manager->persist($meeting);
        }

        $manager->flush();
    }
}
