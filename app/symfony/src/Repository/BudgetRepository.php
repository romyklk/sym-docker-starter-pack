<?php

namespace App\Repository;

use App\Entity\Budget;
use App\Entity\Entite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Budget>
 */
class BudgetRepository extends ServiceEntityRepository
{
    public const ALIAS = 'budget';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Budget::class);
    }

    /**
     * @return Budget[]
     */
    public function getByEntity(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.entity', 'entity')
            ->andWhere(self::ALIAS . '.entity = :entity')
            ->setParameter('entity', $entite)
            ->orderBy(self::ALIAS . '.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
