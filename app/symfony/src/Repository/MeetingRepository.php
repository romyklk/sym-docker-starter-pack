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
     * Compte le nombre de personnes inscrites à un événement (availability)
     * Compte toutes les réservations quel que soit leur statut.
     */
    public function countPeopleByAvailability(Availability $availability): int
    {
        try {
            // Utiliser COUNT(*) pour vérifier d'abord s'il y a des réservations
            $count = $this->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->innerJoin('m.availabilities', 'av')
                ->where('av.id = :availabilityId')
                ->setParameter('availabilityId', $availability->getId())
                ->getQuery()
                ->getSingleScalarResult();

            if (0 == $count) {
                return 0; // Aucune réservation trouvée
            }

            // S'il y a des réservations, calculer la somme des personnes
            $sum = $this->createQueryBuilder('m')
                ->select('SUM(m.numberOfPeople)')
                ->innerJoin('m.availabilities', 'av')
                ->where('av.id = :availabilityId')
                ->setParameter('availabilityId', $availability->getId())
                ->getQuery()
                ->getSingleScalarResult();

            return $sum ? (int) $sum : 0;
        } catch (\Exception $e) {
            // En cas d'erreur, retourner 0 et logger l'erreur
            // Si vous avez un logger, vous pouvez l'utiliser ici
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
            // En cas d'erreur, retourner false
            return false;
        }
    }

    /**
     * Récupère toutes les réservations d'un utilisateur avec les informations associées.
     *
     * @return array<int, Meeting> Tableau de réservations avec les détails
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
            // En cas d'erreur, retourner un tableau vide
            return [];
        }
    }

    /**
     * Récupère les réservations d'un utilisateur filtrées par statut.
     *
     * @param array<int, string> $statuses Liste des statuts à inclure
     *
     * @return array<int, Meeting> Tableau de réservations filtrées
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
