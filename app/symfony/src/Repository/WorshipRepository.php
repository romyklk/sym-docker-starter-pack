<?php

namespace App\Repository;

use App\Entity\Entite;
use App\Entity\User;
use App\Entity\Worship;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Worship>
 */
class WorshipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Worship::class);
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function findFiltered(array $filters = [], ?User $user = null, ?Entite $entite = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('w');

        if ($entite) {
            $qb->andWhere('w.entity = :entity')
                ->setParameter('entity', $entite);
        }

        if (!empty($filters['myWorships']) && $user) {
            $qb->andWhere('w.createdBy = :user')
                ->setParameter('user', $user);
        }

        if (!empty($filters['upcoming'])) {
            $tomorrow = new \DateTimeImmutable('tomorrow midnight');
            $qb->andWhere('w.startDate >= :tomorrow')
                ->setParameter('tomorrow', $tomorrow);
        }

        if (!empty($filters['ongoing'])) {
            $todayStart = new \DateTimeImmutable('today midnight');
            $todayEnd = new \DateTimeImmutable('today 23:59:59');

            $qb->andWhere('w.startDate BETWEEN :todayStart AND :todayEnd')
                ->setParameter('todayStart', $todayStart)
                ->setParameter('todayEnd', $todayEnd);
        }

        if (!empty($filters['past'])) {
            $today = new \DateTimeImmutable('today midnight');
            $qb->andWhere('w.startDate < :today')
                ->setParameter('today', $today);
        }

        if (!empty($filters['thisMonth'])) {
            $firstDayOfMonth = new \DateTimeImmutable('first day of this month midnight');
            $lastDayOfMonth = new \DateTimeImmutable('last day of this month 23:59:59');

            $qb->andWhere('w.startDate BETWEEN :firstDay AND :lastDay')
                ->setParameter('firstDay', $firstDayOfMonth)
                ->setParameter('lastDay', $lastDayOfMonth);
        }
        if (!empty($filters['search'])) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('w.name', ':search'),
                $qb->expr()->like('w.theme', ':search'),
                $qb->expr()->like('w.description', ':search')
            ))
                ->setParameter('search', '%'.$filters['search'].'%');
        }

        return $qb;
    }

    /**
     * Récupère les cultes pour l'entité d'un utilisateur.
     *
     * @return array<int, Worship>
     */
    public function findWorshipsByUserEntity(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        return $this->createQueryBuilder('w')
            ->where('w.entity = :entity')
            ->setParameter('entity', $user->getEntite())
            ->orderBy('w.startDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre de worships pour une entité donnée.
     */
    public function countByEntite(Entite $entite): int
    {
        return $this->createQueryBuilder('w')
            ->select('COUNT(w.id)')
            ->where('w.entity = :entity')
            ->setParameter('entity', $entite)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère les prochains cultes pour une entité (limités à un nombre spécifié).
     *
     * @param Entite $entite L'entité concernée
     * @param int    $limit  Le nombre maximum de cultes à récupérer
     *
     * @return array<int, Worship> Les prochains cultes
     */
    public function findUpcomingWorships(Entite $entite, int $limit = 3): array
    {
        return $this->createQueryBuilder('w')
            ->where('w.entity = :entite')
            ->andWhere('w.startDate >= :now')
            ->setParameter('entite', $entite)
            ->setParameter('now', new \DateTime())
            ->orderBy('w.startDate', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Récupère les cultes pour un mois spécifique.
     *
     * @param Entite $entite L'entité concernée
     * @param int    $year   L'année
     * @param int    $month  Le mois (1-12)
     *
     * @return array<int, Worship> Les cultes du mois
     */
    public function findWorshipsForMonth(Entite $entite, int $year, int $month): array
    {
        $startDate = new \DateTime("$year-$month-01");
        $endDate = clone $startDate;
        $endDate->modify('last day of this month');

        return $this->createQueryBuilder('w')
            ->where('w.entity = :entite')
            ->andWhere('w.startDate >= :startDate')
            ->andWhere('w.startDate <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }
}
