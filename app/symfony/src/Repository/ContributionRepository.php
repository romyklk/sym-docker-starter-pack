<?php

namespace App\Repository;

use App\Entity\Contribution;
use App\Entity\Entite;
use App\Enum\ContributionStatusEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
            ->leftJoin(self::ALIAS . '.createdBy', 'u')
            ->leftJoin(self::ALIAS . '.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS . '.church = :church')
            ->setParameter('church', $entite)
            ->orderBy(self::ALIAS . '.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Contribution[]
     */
    public function getActiveByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.createdBy', 'u')
            ->leftJoin(self::ALIAS . '.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS . '.church = :church')
            ->andWhere(self::ALIAS . '.status = :status')
            ->setParameter('church', $entite)
            ->setParameter('status', ContributionStatusEnum::ACTIVE)
            ->orderBy(self::ALIAS . '.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Contribution[]
     */
    public function getByEntiteAndStatus(Entite $entite, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.createdBy', 'u')
            ->leftJoin(self::ALIAS . '.contributionTransactions', 'ct')
            ->addSelect('u', 'ct')
            ->where(self::ALIAS . '.church = :church')
            ->setParameter('church', $entite);

        if ($status !== null) {
            $qb->andWhere(self::ALIAS . '.status = :status')
                ->setParameter('status', $status);
        }

        return $qb->orderBy(self::ALIAS . '.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
