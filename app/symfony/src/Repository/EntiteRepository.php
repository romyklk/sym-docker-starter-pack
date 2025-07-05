<?php

namespace App\Repository;

use App\Entity\Budget;
use App\Entity\Donation;
use App\Entity\Entite;
use App\Entity\NewMember;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Entite>
 */
class EntiteRepository extends ServiceEntityRepository
{
    public const ALIAS = 'entite';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entite::class);
    }

    /**
     * Calculates the total budget for a given entity and year.
     */
    public function calculateTotalBudgetForYear(Entite $entite, int $year): float
    {
        $startDate = new \DateTime("{$year}-01-01");
        $endDate = new \DateTime("{$year}-12-31 23:59:59");

        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('SUM(b.amount) as totalBudget')
            ->from(Budget::class, 'b')
            ->join('b.entity', self::ALIAS)
            ->where(self::ALIAS.' = :entite')
            ->andWhere('b.createdAt >= :startDate')
            ->andWhere('b.createdAt <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getOneOrNullResult();

        return (float) ($result['totalBudget'] ?? 0);
    }

    /**
     * Calculates the total donations for a given entity and year.
     */
    public function calculateTotalDonationsForYear(Entite $entite, int $year): float
    {
        $startDate = new \DateTime("{$year}-01-01");
        $endDate = new \DateTime("{$year}-12-31 23:59:59");

        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('SUM(d.amount) as totalDonations')
            ->from(Donation::class, 'd')
            ->join('d.worship', 'w')
            ->join('w.entity', self::ALIAS)
            ->where(self::ALIAS.' = :entite')
            ->andWhere('d.dateDonation >= :startDate')
            ->andWhere('d.dateDonation <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getOneOrNullResult();

        return (float) ($result['totalDonations'] ?? 0);
    }

    /**
     * Compte le nombre d'utilisateurs actifs pour une entité donnée.
     */
    public function countActiveUsersByEntity(Entite $entite): int
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('COUNT(u.id) as activeUsers')
            ->from(User::class, 'u')
            ->where('u.entite = :entite')
            ->andWhere('u.enabled = :enabled')
            ->andWhere('u.deletedAt IS NULL')
            ->setParameter('entite', $entite)
            ->setParameter('enabled', true)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result;
    }

    /**
     * Compte le nombre d'utilisateurs inactifs pour une entité donnée.
     */
    public function countInactiveUsersByEntity(Entite $entite): int
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('COUNT(u.id) as inactiveUsers')
            ->from(User::class, 'u')
            ->where('u.entite = :entite')
            ->andWhere('u.enabled = :enabled')
            ->andWhere('u.deletedAt IS NULL')
            ->setParameter('entite', $entite)
            ->setParameter('enabled', false)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result;
    }

    /**
     * Compte le nombre total d'utilisateurs pour une entité donnée.
     */
    public function countTotalUsersByEntity(Entite $entite): int
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('COUNT(u.id) as totalUsers')
            ->from(User::class, 'u')
            ->where('u.entite = :entite')
            ->andWhere('u.deletedAt IS NULL')
            ->setParameter('entite', $entite)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result;
    }

    /**
     * Compte le nombre de nouveaux membres pour une entité donnée pour une année spécifique.
     */
    public function countNewMembersByEntityAndYear(Entite $entite, int $year): int
    {
        $startDate = new \DateTime("{$year}-01-01");
        $endDate = new \DateTime("{$year}-12-31 23:59:59");

        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('COUNT(nm.id) as totalNewMembers')
            ->from(NewMember::class, 'nm')
            ->join('nm.worship', 'w')
            ->join('w.entity', 'e')
            ->where('e.id = :entiteId')
            ->andWhere('nm.deletedAt IS NULL')
            ->andWhere('nm.createdAt >= :startDate')
            ->andWhere('nm.createdAt <= :endDate')
            ->setParameter('entiteId', $entite->getId())
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result;
    }

    /**
     * Calcule le pourcentage de nouveaux membres par rapport au total des utilisateurs par année.
     */
    public function calculateNewMembersPercentageByYear(Entite $entite, int $year): float
    {
        $totalUsers = $this->countTotalUsersByEntity($entite);
        $newMembersCount = $this->countNewMembersByEntityAndYear($entite, $year);

        if ($totalUsers > 0) {
            return ($newMembersCount / $totalUsers) * 100;
        }

        return 0.0;
    }

    /**
     * Compte le nombre d'utilisateurs actifs pour une entité donnée par genre.
     */
    public function countActiveUsersByEntityAndGender(Entite $entite, string $gender): int
    {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('COUNT(u.id) as activeUsers')
            ->from(User::class, 'u')
            ->where('u.entite = :entite')
            ->andWhere('u.enabled = :enabled')
            ->andWhere('u.deletedAt IS NULL')
            ->andWhere('u.gender = :gender')
            ->setParameter('entite', $entite)
            ->setParameter('enabled', true)
            ->setParameter('gender', $gender)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $result;
    }

    /**
     * Calcule le total budget pour un mois donné d'une entité.
     */
    public function calculateTotalBudgetForMonth(Entite $entite, int $year, int $month): float
    {
        $startDate = new \DateTime("{$year}-{$month}-01");
        $endDate = clone $startDate;
        $endDate->modify('last day of this month')->setTime(23, 59, 59);

        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('SUM(b.amount) as totalBudget')
            ->from(Budget::class, 'b')
            ->join('b.entity', self::ALIAS)
            ->where(self::ALIAS.' = :entite')
            ->andWhere('b.createdAt >= :startDate')
            ->andWhere('b.createdAt <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getOneOrNullResult();

        return (float) ($result['totalBudget'] ?? 0);
    }

    /**
     * Calcule le total des dons pour un mois donné d'une entité.
     * Ne prend en compte QUE les dons liés à un culte de cette entité spécifique.
     */
    public function calculateTotalDonationsForMonth(Entite $entite, int $year, int $month): float
    {
        $startDate = new \DateTime("{$year}-{$month}-01");
        $endDate = clone $startDate;
        $endDate->modify('last day of this month')->setTime(23, 59, 59);

        $qb = $this->getEntityManager()->createQueryBuilder();

        $result = $qb->select('SUM(d.amount) as totalDonations')
            ->from(Donation::class, 'd')
            ->join('d.worship', 'w')
            ->join('w.entity', self::ALIAS)
            ->where(self::ALIAS.' = :entite')
            ->andWhere('d.dateDonation >= :startDate')
            ->andWhere('d.dateDonation <= :endDate')
            ->andWhere('d.amount IS NOT NULL')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getOneOrNullResult();

        return (float) ($result['totalDonations'] ?? 0);
    }

    /**
     * Optimisation: Calcule tous les budgets mensuels d'une entité en une seule requête groupée.
     * Remplace 7+ requêtes individuelles par 1 seule requête optimisée.
     *
     * @return array<int, float> Index = mois (1-12), Valeur = montant total
     */
    public function calculateMonthlyBudgetDataBatch(Entite $entite, int $year, int $maxMonth): array
    {
        $startDate = new \DateTimeImmutable("{$year}-01-01");
        $endDate = new \DateTimeImmutable("{$year}-{$maxMonth}-31 23:59:59");

        $qb = $this->getEntityManager()->createQueryBuilder();

        // Récupération de tous les budgets de l'année (plus simple et compatible)
        $budgets = $qb->select('b.amount, b.createdAt')
            ->from(Budget::class, 'b')
            ->join('b.entity', 'e')
            ->where('e = :entite')
            ->andWhere('b.createdAt >= :startDate')
            ->andWhere('b.createdAt <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();

        // Groupement par mois côté PHP
        $monthlyData = array_fill(1, $maxMonth, 0.0);

        foreach ($budgets as $budget) {
            $createdAt = $budget['createdAt'];
            if ($createdAt instanceof \DateTimeImmutable) {
                $month = (int) $createdAt->format('n'); // n = mois sans zéro initial (1-12)
                $amount = (float) $budget['amount'];

                // $month est déjà forcé en int et format('n') retourne toujours >= 1, donc pas besoin de vérifier $month >= 1
                if ($month <= $maxMonth) {
                    $monthlyData[$month] += $amount;
                }
            }
        }

        return array_values($monthlyData); // Retourner array indexé à partir de 0
    }

    /**
     * Optimisation: Calcule toutes les donations mensuelles d'une entité en une seule requête groupée.
     * Remplace 7+ requêtes individuelles par 1 seule requête optimisée.
     *
     * @return array<int, float> Index = mois (1-12), Valeur = montant total
     */
    public function calculateMonthlyDonationDataBatch(Entite $entite, int $year, int $maxMonth): array
    {
        $startDate = new \DateTimeImmutable("{$year}-01-01");
        $endDate = new \DateTimeImmutable("{$year}-{$maxMonth}-31 23:59:59");

        $qb = $this->getEntityManager()->createQueryBuilder();

        // Récupération de toutes les donations de l'année (plus simple et compatible)
        $donations = $qb->select('d.amount, d.dateDonation')
            ->from(Donation::class, 'd')
            ->join('d.worship', 'w')
            ->join('w.entity', 'e')
            ->where('e = :entite')
            ->andWhere('d.dateDonation >= :startDate')
            ->andWhere('d.dateDonation <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();

        // Groupement par mois côté PHP
        $monthlyData = array_fill(1, $maxMonth, 0.0);

        foreach ($donations as $donation) {
            $dateDonation = $donation['dateDonation'];
            if ($dateDonation instanceof \DateTimeImmutable) {
                $month = (int) $dateDonation->format('n'); // n = mois sans zéro initial (1-12)
                $amount = (float) $donation['amount'];

                if ($month <= $maxMonth) {
                    $monthlyData[$month] += $amount;
                }
            }
        }

        return array_values($monthlyData); // Retourner array indexé à partir de 0
    }

    /**
     * Récupère les années disponibles pour une entité (budgets et donations confondus).
     * Optimisé avec requêtes natives pour extraire les années.
     *
     * @return array<int> Liste des années triées par ordre décroissant
     */
    public function getAvailableYears(Entite $entite): array
    {
        $entityManager = $this->getEntityManager();

        // Récupération des années des budgets avec requête native optimisée
        $budgetQuery = $entityManager->createQuery(
            'SELECT b.createdAt 
             FROM '.Budget::class.' b 
             WHERE b.entity = :entite
             AND b.createdAt IS NOT NULL'
        );
        $budgetQuery->setParameter('entite', $entite);
        $budgetResults = $budgetQuery->getResult();

        // Récupération des années des donations avec requête native optimisée
        $donationQuery = $entityManager->createQuery(
            'SELECT d.dateDonation 
             FROM '.Donation::class.' d 
             JOIN d.worship w 
             WHERE w.entity = :entite
             AND d.dateDonation IS NOT NULL'
        );
        $donationQuery->setParameter('entite', $entite);
        $donationResults = $donationQuery->getResult();

        // Extraction des années côté PHP (plus fiable que les fonctions SQL)
        $years = [];

        // Traitement des budgets
        foreach ($budgetResults as $result) {
            $date = $result['createdAt'];
            if ($date instanceof \DateTimeInterface) {
                $year = (int) $date->format('Y');
                $years[] = $year;
            }
        }

        // Traitement des donations
        foreach ($donationResults as $result) {
            $date = $result['dateDonation'];
            if ($date instanceof \DateTimeInterface) {
                $year = (int) $date->format('Y');
                $years[] = $year;
            }
        }

        // Suppression des doublons et tri décroissant
        $uniqueYears = array_unique($years);
        rsort($uniqueYears);

        // Si aucune année trouvée, retourner l'année courante
        return !empty($uniqueYears) ? $uniqueYears : [(int) date('Y')];
    }
}
