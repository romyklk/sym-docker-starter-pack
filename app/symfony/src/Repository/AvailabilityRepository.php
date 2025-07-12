<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Availability>
 */
class AvailabilityRepository extends ServiceEntityRepository
{
    public const ALIAS = 'a';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Availability::class);
    }

    /**
     * Retourne les créneaux d'un admin pour une période donnée.
     *
     * @return Availability[]
     */
    public function findByAdminAndPeriod(User $admin, \DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.member = :admin')
            ->andWhere(self::ALIAS.'.dateStart >= :start')
            ->andWhere(self::ALIAS.'.dateEnd <= :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy(self::ALIAS.'.dateStart', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne tous les créneaux disponibles (où il reste des places).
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
            ->where(self::ALIAS.'.member = :admin')
            ->andWhere(self::ALIAS.'.dateStart BETWEEN :start AND :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy(self::ALIAS.'.dateStart', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les disponibilités d'un jour donné pour limiter le nombre de RDV/jour.
     */
    public function countSlotsForDay(User $admin, \DateTimeInterface $day): int
    {
        $start = (new \DateTimeImmutable($day->format('Y-m-d')))->setTime(0, 0);
        $end = (new \DateTimeImmutable($day->format('Y-m-d')))->setTime(23, 59);

        return $this->createQueryBuilder(self::ALIAS)
            ->select('COUNT('.self::ALIAS.'.id)')
            ->where(self::ALIAS.'.member = :admin')
            ->andWhere(self::ALIAS.'.dateStart BETWEEN :start AND :end')
            ->setParameter('admin', $admin)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère tous les créneaux d'un mois donné pour duplication.
     *
     * @return Availability[]
     */
    public function findByMonth(User $admin, int $month, int $year): array
    {
        $start = new \DateTimeImmutable("$year-$month-01 00:00:00");
        $end = $start->modify('last day of this month')->setTime(23, 59, 59);

        return $this->findByAdminAndPeriod($admin, $start, $end);
    }

    /**
     * Crée un QueryBuilder de base pour les disponibilités d'une entité avec filtres.
     */
    public function createFilteredQueryBuilder(
        Entite $entite,
        ?string $searchTerm = null,
        ?string $meetingId = null,
    ): QueryBuilder {
        $queryBuilder = $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.entite = :entite')
            ->setParameter('entite', $entite);

        if ($searchTerm) {
            $queryBuilder
                ->andWhere(self::ALIAS.'.name LIKE :search OR '.self::ALIAS.'.description LIKE :search')
                ->setParameter('search', '%'.$searchTerm.'%');
        }

        if ($meetingId) {
            $queryBuilder
                ->andWhere(self::ALIAS.'.meeting = :meetingId')
                ->setParameter('meetingId', $meetingId);
        }

        return $queryBuilder;
    }

    /**
     * Applique le tri au QueryBuilder en fonction des paramètres fournis.
     */
    public function applySorting(QueryBuilder $queryBuilder, ?string $sortField = null, ?string $sortDirection = null): QueryBuilder
    {
        // Tri par défaut sur created_at DESC si aucun tri n'est spécifié
        if (!$sortField) {
            return $queryBuilder->orderBy(self::ALIAS.'.createdAt', 'DESC');
        }

        // Mapping des champs de tri disponibles
        $sortMapping = [
            'name' => self::ALIAS.'.name',
            'dateStart' => self::ALIAS.'.dateStart',
            'dateEnd' => self::ALIAS.'.dateEnd',
            'maxMeeting' => self::ALIAS.'.maxMeeting',
            'created' => self::ALIAS.'.createdAt',
            'member' => 'CASE WHEN m.firstName IS NULL THEN \'\' ELSE CONCAT(m.firstName, \' \', m.lastName) END',
        ];

        // Si le champ de tri est valide
        if (isset($sortMapping[$sortField])) {
            // Si le champ est membre, on doit faire un left join
            if ('member' === $sortField && !$queryBuilder->getDQLPart('join')) {
                $queryBuilder->leftJoin(self::ALIAS.'.member', 'm');
            }

            $direction = in_array(strtoupper($sortDirection), ['ASC', 'DESC']) ? strtoupper($sortDirection) : 'ASC';
            $queryBuilder->orderBy($sortMapping[$sortField], $direction);
        } else {
            // Tri par défaut
            $queryBuilder->orderBy(self::ALIAS.'.createdAt', 'DESC');
        }

        return $queryBuilder;
    }

    /**
     * Récupère les disponibilités filtrées et triées pour une entité.
     */
    public function getFilteredAndSortedAvailabilities(
        Entite $entite,
        ?string $searchTerm = null,
        ?string $meetingId = null,
        ?string $sortField = null,
        ?string $sortDirection = null,
    ): QueryBuilder {
        $queryBuilder = $this->createFilteredQueryBuilder($entite, $searchTerm, $meetingId);

        return $this->applySorting($queryBuilder, $sortField, $sortDirection);
    }

    /**
     * Crée un QueryBuilder pour rechercher des disponibilités.
     *
     * @param string|null $search Terme de recherche
     * @param Entite|null $entite Entité à filtrer
     */
    public function createSearchQueryBuilder(?string $search = null, ?Entite $entite = null): QueryBuilder
    {
        $qb = $this->createQueryBuilder('a');

        if ($entite) {
            $qb->andWhere('a.entite = :entite')
                ->setParameter('entite', $entite);
        }

        if ($search) {
            $qb->andWhere('a.name LIKE :search OR a.description LIKE :search')
                ->setParameter('search', '%'.$search.'%');
        }

        return $qb;
    }

    /**
     * Vérifie s'il existe une availability conflictuelle.
     */
    public function findConflictingAvailability(
        Availability $originalAvailability,
        \DateTimeImmutable $newDateStart,
        \DateTimeImmutable $newDateEnd,
    ): ?Availability {
        $qb = $this->createQueryBuilder('a')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart = :dateStart')
            ->andWhere('a.dateEnd = :dateEnd')
            ->andWhere('a.id != :originalId')
            ->setParameter('entite', $originalAvailability->getEntite())
            ->setParameter('dateStart', $newDateStart)
            ->setParameter('dateEnd', $newDateEnd)
            ->setParameter('originalId', $originalAvailability->getId());

        $originalName = $originalAvailability->getName();
        if (null === $originalName || '' === trim($originalName)) {
            // Si le nom original est vide, chercher les availabilities sans nom
            $qb->andWhere('(a.name IS NULL OR a.name = \'\')');
        } else {
            // Si le nom original existe, chercher les availabilities avec le même nom
            $qb->andWhere('a.name = :name')
                ->setParameter('name', $originalName);
        }

        return $qb->getQuery()->getOneOrNullResult();
    }

    /**
     * Vérifie s'il existe une availability conflictuelle avec une requête fresh (non cachée).
     * Utile après des modifications récentes en base de données.
     */
    public function findConflictingAvailabilityFresh(
        Availability $originalAvailability,
        \DateTimeImmutable $newDateStart,
        \DateTimeImmutable $newDateEnd,
    ): ?Availability {
        $qb = $this->createQueryBuilder('a')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart = :dateStart')
            ->andWhere('a.dateEnd = :dateEnd')
            ->andWhere('a.id != :originalId')
            ->setParameter('entite', $originalAvailability->getEntite())
            ->setParameter('dateStart', $newDateStart)
            ->setParameter('dateEnd', $newDateEnd)
            ->setParameter('originalId', $originalAvailability->getId());

        $originalName = $originalAvailability->getName();
        if (null === $originalName || '' === trim($originalName)) {
            $qb->andWhere('(a.name IS NULL OR a.name = \'\')');
        } else {
            $qb->andWhere('a.name = :name')
                ->setParameter('name', $originalName);
        }

        return $qb->getQuery()
            ->useQueryCache(false)  // Désactiver le cache de requête
            ->getOneOrNullResult();
    }

    /**
     * Trouve les availabilities selon des filtres avec un QueryBuilder personnalisé.
     *
     * @param Entite|null          $entite  Entité à filtrer
     * @param array<string, mixed> $filters Filtres à appliquer
     *
     * @return array<int, Availability> Liste des availabilities
     */
    public function findByFiltersArray(?Entite $entite = null, array $filters = []): array
    {
        $queryBuilder = $this->createQueryBuilder('a');

        // Filtrage par entité
        if (null !== $entite) {
            $queryBuilder->andWhere('a.entite = :entite')
                ->setParameter('entite', $entite);
        }

        // Filtrage par statut
        if (!empty($filters['status']) && 'all' !== $filters['status']) {
            $now = new \DateTimeImmutable();
            switch ($filters['status']) {
                case 'active':
                    $queryBuilder->andWhere('a.dateStart <= :now')
                        ->andWhere('a.dateEnd >= :now')
                        ->setParameter('now', $now);
                    break;
                case 'upcoming':
                    $queryBuilder->andWhere('a.dateStart > :now')
                        ->setParameter('now', $now);
                    break;
                case 'past':
                    $queryBuilder->andWhere('a.dateEnd < :now')
                        ->setParameter('now', $now);
                    break;
            }
        }

        // Filtrage par recherche
        if (!empty($filters['search'])) {
            $queryBuilder->andWhere('a.name LIKE :search')
                ->setParameter('search', '%'.$filters['search'].'%');
        }

        // Filtrage par date de début
        if (!empty($filters['dateStart'])) {
            $queryBuilder->andWhere('a.dateStart >= :dateStart')
                ->setParameter('dateStart', $filters['dateStart']);
        }

        // Filtrage par date de fin
        if (!empty($filters['dateEnd'])) {
            $queryBuilder->andWhere('a.dateEnd <= :dateEnd')
                ->setParameter('dateEnd', $filters['dateEnd']);
        }

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Récupère les disponibilités pour un mois spécifique.
     *
     * @param Entite $entite L'entité concernée
     * @param int    $year   L'année
     * @param int    $month  Le mois (1-12)
     *
     * @return array<int, Availability> Les disponibilités du mois
     */
    public function findAvailabilitiesForMonth(Entite $entite, int $year, int $month): array
    {
        $startDate = new \DateTime("$year-$month-01");
        $endDate = clone $startDate;
        $endDate->modify('last day of this month');

        return $this->createQueryBuilder('a')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart >= :startDate')
            ->andWhere('a.dateStart <= :endDate')
            ->setParameter('entite', $entite)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }
}
