<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Meeting>
 */
class MeetingRepository extends ServiceEntityRepository
{
    public const ALIAS = 'meeting';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meeting::class);
    }

    /**
     * @return Meeting[] Returns an array of Meeting objects
     */
    public function getByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.entite', 'entity')
            ->andWhere('entity = :entite')
            ->setParameter('entite', $entite)
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre de personnes inscrites à un événement (availability).
     */
    public function countPeopleByAvailability(Availability $availability): int
    {
        try {
            $count = $this->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->innerJoin('m.availabilities', 'av')
                ->where('av.id = :availabilityId')
                ->setParameter('availabilityId', $availability->getId())
                ->getQuery()
                ->getSingleScalarResult();

            if (0 == $count) {
                return 0;
            }

            $sum = $this->createQueryBuilder('m')
                ->select('SUM(m.numberOfPeople)')
                ->innerJoin('m.availabilities', 'av')
                ->where('av.id = :availabilityId')
                ->setParameter('availabilityId', $availability->getId())
                ->getQuery()
                ->getSingleScalarResult();

            return $sum ? (int) $sum : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Vérifie si un utilisateur a déjà une réservation pour un événement spécifique.
     */
    public function hasUserReservationForAvailability(User $user, Availability $availability): bool
    {
        try {
            $count = $this->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->innerJoin('m.availabilities', 'a')
                ->where('a.id = :availabilityId')
                ->andWhere('m.member = :userId')
                ->setParameter('availabilityId', $availability->getId())
                ->setParameter('userId', $user->getId())
                ->getQuery()
                ->getSingleScalarResult();

            return $count > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Récupère toutes les réservations d'un utilisateur avec les informations associées.
     *
     * @return array<int, Meeting>
     */
    public function getUserMeetingsWithDetails(User $user): array
    {
        try {
            return $this->createQueryBuilder('m')
                ->select('m', 'a', 'e')
                ->leftJoin('m.availabilities', 'a')
                ->leftJoin('m.entite', 'e')
                ->where('m.member = :userId')
                ->setParameter('userId', $user->getId())
                ->orderBy('m.createdAt', 'DESC')
                ->getQuery()
                ->getResult();
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Récupère les réservations d'un utilisateur filtrées par statut.
     *
     * @param array<int, string> $statuses
     *
     * @return array<int, Meeting>
     */
    public function getUserMeetingsByStatus(User $user, array $statuses = []): array
    {
        $qb = $this->createQueryBuilder('m')
            ->leftJoin('m.availabilities', 'a')
            ->leftJoin('m.entite', 'e')
            ->where('m.member = :userId')
            ->setParameter('userId', $user->getId());

        if (!empty($statuses)) {
            $qb->andWhere('m.status IN (:statuses)')
               ->setParameter('statuses', $statuses);
        }

        return $qb->orderBy('m.createdAt', 'DESC')
                 ->getQuery()
                 ->getResult();
    }
}
