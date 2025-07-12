<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\Meeting;
use App\Entity\User;
use App\Enum\MeetingStatusEnum;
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
     * Récupère les rendez-vous d'une entité triés par date de création décroissante.
     *
     * @param Entite $entite L'entité pour laquelle récupérer les rendez-vous
     *
     * @return Meeting[] Tableau des rendez-vous triés
     */
    public function getMeetingsSortedByCreationDate(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Crée un QueryBuilder pour récupérer les rendez-vous filtrés.
     *
     * @param Entite      $entite L'entité pour laquelle récupérer les rendez-vous
     * @param string|null $status Statut des rendez-vous à récupérer ('all' pour tous)
     *
     * @return \Doctrine\ORM\QueryBuilder Le QueryBuilder configuré
     */
    public function getFilteredMeetingsQueryBuilder(Entite $entite, ?string $status = 'all'): \Doctrine\ORM\QueryBuilder
    {
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC');

        // Si un statut spécifique est demandé (différent de 'all')
        if ('all' !== $status && null !== $status) {
            // Convertir le statut en enum s'il correspond à une valeur valide
            $statusEnum = match ($status) {
                'confirmed' => MeetingStatusEnum::CONFIRMED,
                'pending', 'in_progress' => MeetingStatusEnum::PENDING,
                'archived' => MeetingStatusEnum::ARCHIVED,
                'canceled' => MeetingStatusEnum::CANCELED,
                default => null,
            };

            if (null !== $statusEnum) {
                $qb->andWhere(self::ALIAS.'.status = :status')
                    ->setParameter('status', $statusEnum);
            }
        }

        return $qb;
    }

    /**
     * Récupère les rendez-vous d'une entité filtrés par statut.
     *
     * @param Entite            $entite L'entité pour laquelle récupérer les rendez-vous
     * @param MeetingStatusEnum $status Statut des rendez-vous à récupérer
     *
     * @return Meeting[] Tableau des rendez-vous filtrés
     */
    public function getMeetingsByStatus(Entite $entite, MeetingStatusEnum $status): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.entite = :entite')
            ->andWhere(self::ALIAS.'.status = :status')
            ->setParameter('entite', $entite)
            ->setParameter('status', $status)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre de rendez-vous actifs pour un événement (availability).
     * Dans le système simplifié : retourne 1 si occupé, 0 si libre.
     * Ne compte que les meetings confirmés uniquement.
     */
    public function countPeopleByAvailability(Availability $availability): int
    {
        try {
            $count = $this->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->innerJoin('m.availabilities', 'av')
                ->where('av.id = :availabilityId')
                ->andWhere('m.status = :confirmedStatus')
                ->setParameter('availabilityId', $availability->getId())
                ->setParameter('confirmedStatus', MeetingStatusEnum::CONFIRMED)
                ->getQuery()
                ->getSingleScalarResult();

            // Dans le système simplifié : retourne 1 si il y a au moins un rendez-vous confirmé, 0 sinon
            return $count > 0 ? 1 : 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Vérifie si un utilisateur a déjà une réservation active pour un événement spécifique.
     * Considère les réservations confirmées ET en attente pour éviter les doublons.
     */
    public function hasUserReservationForAvailability(User $user, Availability $availability): bool
    {
        try {
            $count = $this->createQueryBuilder('m')
                ->select('COUNT(m.id)')
                ->innerJoin('m.availabilities', 'a')
                ->where('a.id = :availabilityId')
                ->andWhere('m.member = :userId')
                ->andWhere('m.status IN (:validStatuses)')
                ->setParameter('availabilityId', $availability->getId())
                ->setParameter('userId', $user->getId())
                ->setParameter('validStatuses', [MeetingStatusEnum::CONFIRMED, MeetingStatusEnum::PENDING])
                ->getQuery()
                ->getSingleScalarResult();

            return $count > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Récupère le meeting actif d'un utilisateur pour une disponibilité spécifique.
     * Retourne les meetings confirmés et en attente pour gestion utilisateur.
     */
    public function getUserMeetingForAvailability(User $user, Availability $availability): ?Meeting
    {
        return $this->createQueryBuilder('m')
            ->innerJoin('m.availabilities', 'a')
            ->where('a.id = :availabilityId')
            ->andWhere('m.member = :userId')
            ->andWhere('m.status IN (:validStatuses)')
            ->setParameter('availabilityId', $availability->getId())
            ->setParameter('userId', $user->getId())
            ->setParameter('validStatuses', [MeetingStatusEnum::CONFIRMED, MeetingStatusEnum::PENDING])
            ->getQuery()
            ->getOneOrNullResult();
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

    /**
     * Vérifie si un meeting est expiré (toutes ses disponibilités ont une date de fin passée).
     */
    public function isMeetingExpired(Meeting $meeting): bool
    {
        $now = new \DateTimeImmutable();

        // Si le meeting n'a pas de disponibilités, il n'est pas considéré comme expiré
        if ($meeting->getAvailabilities()->isEmpty()) {
            return false;
        }

        // Compte le nombre de disponibilités dont la date de fin est passée
        $count = $this->createQueryBuilder('m')
            ->select('COUNT(a.id)')
            ->innerJoin('m.availabilities', 'a')
            ->where('m.id = :meetingId')
            ->andWhere('a.dateEnd IS NOT NULL')
            ->andWhere('a.dateEnd < :now')
            ->setParameter('meetingId', $meeting->getId())
            ->setParameter('now', $now)
            ->getQuery()
            ->getSingleScalarResult();

        // Si le nombre de disponibilités expirées est égal au nombre total de disponibilités,
        // alors toutes les disponibilités sont expirées, et donc le meeting est expiré
        return $count == $meeting->getAvailabilities()->count();
    }

    /**
     * Récupère toutes les réunions non archivées et non annulées dont toutes les disponibilités sont expirées.
     *
     * @return Meeting[] Tableau des réunions à archiver
     */
    public function findNonArchivedExpiredMeetings(): array
    {
        $now = new \DateTimeImmutable();

        // Première étape: trouver tous les meetings non archivés et non annulés
        $qb = $this->createQueryBuilder('m')
            ->where('m.status != :archived_status')
            ->andWhere('m.status != :canceled_status')
            ->setParameter('archived_status', MeetingStatusEnum::ARCHIVED)
            ->setParameter('canceled_status', MeetingStatusEnum::CANCELED);

        $meetings = $qb->getQuery()->getResult();

        // Filtrer pour ne garder que les meetings dont toutes les disponibilités sont passées
        return array_filter($meetings, fn ($meeting) => $this->isMeetingExpired($meeting));
    }

    /**
     * Récupère les prochains meetings confirmés.
     *
     * @param Entite $entite L'entité concernée
     *
     * @return array<int, Meeting>
     */
    public function findUpcomingConfirmedMeetings(Entite $entite, int $limit = 3): array
    {
        $now = new \DateTimeImmutable();

        return $this->createQueryBuilder('m')
            ->select('m', 'a', 'e', 'addr')
            ->innerJoin('m.availabilities', 'a')
            ->innerJoin('m.entite', 'e')
            ->leftJoin('e.address', 'addr')
            ->where('m.entite = :entite')
            ->andWhere('m.status = :status')
            ->andWhere('a.dateStart >= :now')
            ->setParameter('entite', $entite)
            ->setParameter('status', MeetingStatusEnum::CONFIRMED)
            ->setParameter('now', $now)
            ->orderBy('a.dateStart', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
