<?php

namespace App\Repository;

use App\Entity\Contribution;
use App\Entity\Entite;
use App\Enum\ContributionStatusEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contribution>
 */
class ContributionRepository extends ServiceEntityRepository
{
    public const string ALIAS = 'contribution';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contribution::class);
    }

    /**
     * @return Contribution[]
     */
    public function getByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.createdBy', 'u')
            ->leftJoin(self::ALIAS.'.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS.'.church = :church')
            ->setParameter('church', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Contribution[]
     */
    public function getActiveByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.createdBy', 'u')
            ->leftJoin(self::ALIAS.'.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS.'.church = :church')
            ->andWhere(self::ALIAS.'.status = :status')
            ->setParameter('church', $entite)
            ->setParameter('status', ContributionStatusEnum::ACTIVE)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Contribution[]
     */
    public function getByEntiteAndStatus(Entite $entite, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.createdBy', 'u')
            ->leftJoin(self::ALIAS.'.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS.'.church = :church')
            ->setParameter('church', $entite);

        if (null !== $status) {
            $qb->andWhere(self::ALIAS.'.status = :status')
                ->setParameter('status', $status);
        }

        return $qb->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Construit une requête filtrée.
     *
     * @param array<string, string> $filters
     */
    public function createFilteredQuery(Entite $church, array $filters = []): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.createdBy', 'u')
            ->leftJoin('c.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where('c.church = :church')
            ->setParameter('church', $church);

        if (!empty($filters['status'])) {
            $status = match ($filters['status']) {
                'active' => ContributionStatusEnum::ACTIVE,
                'closed' => ContributionStatusEnum::CLOSED,
                default => null,
            };

            if (null !== $status) {
                $qb->andWhere('c.status = :status')
                    ->setParameter('status', $status);
            }
        }

        if (!empty($filters['search'])) {
            $qb->andWhere('(c.name LIKE :search OR c.description LIKE :search)')
                ->setParameter('search', '%'.$filters['search'].'%');
        }

        $this->applySorting($qb, $filters);

        return $qb;
    }

    /**
     * Applique l'ordre de tri selon les filtres.
     *
     * @param array<string, string> $filters
     */
    private function applySorting(QueryBuilder $qb, array $filters): void
    {
        $orderApplied = false;

        if (!empty($filters['sort_name'])) {
            $qb->addOrderBy('c.name', strtoupper($filters['sort_name']));
            $orderApplied = true;
        }

        if (!empty($filters['sort_created'])) {
            $qb->addOrderBy('c.createdAt', strtoupper($filters['sort_created']));
            $orderApplied = true;
        }

        if (!empty($filters['sort_balance'])) {
            $qb->addOrderBy('c.balance', strtoupper($filters['sort_balance']));
            $orderApplied = true;
        }

        if (!$orderApplied) {
            $qb->orderBy('c.createdAt', 'DESC');
        }
    }

    /**
     * Calcule les statistiques de base pour une église.
     *
     * @return array<string, mixed>
     */
    public function getBasicStats(Entite $church): array
    {
        return $this->createQueryBuilder('c')
            ->select([
                'COUNT(c.id) as total_contributions',
                'COALESCE(SUM(c.balance), 0) as total_balance',
            ])
            ->where('c.church = :church')
            ->setParameter('church', $church)
            ->getQuery()
            ->getSingleResult();
    }

    /**
     * Calcule les statistiques par statut pour une église.
     *
     * @return array<string, mixed>
     */
    public function getStatsByStatus(Entite $church, ContributionStatusEnum $status): array
    {
        $alias = ContributionStatusEnum::ACTIVE === $status ? 'active' : 'closed';

        return $this->createQueryBuilder('c')
            ->select([
                sprintf('COUNT(c.id) as %s_contributions', $alias),
                sprintf('COALESCE(SUM(c.balance), 0) as total_%s_balance', $alias),
            ])
            ->where('c.church = :church')
            ->andWhere('c.status = :status')
            ->setParameter('church', $church)
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleResult();
    }
}
