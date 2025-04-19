<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Availability>
 */
class AvailabilityRepository extends ServiceEntityRepository
{
    public const ALIAS = 'availability';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Availability::class);
    }

    /**
     * Retourne les créneaux d’un admin pour une période donnée.
     *
     * @return Availability[]
     */
    public function findByAdminAndPeriod(User $admin, \DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.admin = :admin')
            ->andWhere(self::ALIAS.'.startAt >= :start')
            ->andWhere(self::ALIAS.'.endAt <= :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy(self::ALIAS.'.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne tous les créneaux disponibles (où il reste des places).
     * Cette méthode devra être complétée avec un LEFT JOIN sur Meeting.
     *
     * @return Availability[]
     *
     * @throws \Exception
     */
    public function findAvailableSlots(User $admin, \DateTimeInterface $date): array
    {
        $start = (new \DateTimeImmutable($date->format('Y-m-d')))->setTime(0, 0);
        $end = (new \DateTimeImmutable($date->format('Y-m-d')))->setTime(23, 59);

        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.admin = :admin')
            ->andWhere(self::ALIAS.'.startAt BETWEEN :start AND :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy(self::ALIAS.'.startAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les disponibilités d’un jour donné pour limiter le nombre de RDV/jour.
     */
    public function countSlotsForDay(User $admin, \DateTimeInterface $day): int
    {
        $start = (new \DateTimeImmutable($day->format('Y-m-d')))->setTime(0, 0);
        $end = (new \DateTimeImmutable($day->format('Y-m-d')))->setTime(23, 59);

        return $this->createQueryBuilder(self::ALIAS)
            ->select('COUNT('.self::ALIAS.'.id)')
            ->where(self::ALIAS.'.admin = :admin')
            ->andWhere(self::ALIAS.'.startAt BETWEEN :start AND :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère tous les créneaux d’un mois donné pour duplication.
     *
     * @return Availability[]
     */
    public function findByMonth(User $admin, int $month, int $year): array
    {
        $start = new \DateTimeImmutable("$year-$month-01 00:00:00");
        $end = $start->modify('last day of this month')->setTime(23, 59, 59);

        return $this->findByAdminAndPeriod($admin, $start, $end);
    }
}
