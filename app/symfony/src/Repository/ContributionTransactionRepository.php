<?php

namespace App\Repository;

use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ContributionTransaction>
 */
class ContributionTransactionRepository extends ServiceEntityRepository
{
    public const string ALIAS = 'ct';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContributionTransaction::class);
    }

    /**
     * @return ContributionTransaction[]
     */
    public function getByContribution(Contribution $contribution): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.createdBy', 'u')
            ->addSelect('u')
            ->leftJoin(self::ALIAS.'.contribution', 'c')
            ->addSelect('c')
            ->andWhere(self::ALIAS.'.contribution = :contribution')
            ->setParameter('contribution', $contribution)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
