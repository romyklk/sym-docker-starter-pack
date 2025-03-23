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
            ->leftJoin(self::ALIAS.'.entity', 'entity')
            ->andWhere(self::ALIAS.'.entity = :entity')
            ->setParameter('entity', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Budget[]
     */
    public function findAllFavoriteByEntity(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.entity', 'entity')
            ->andWhere(self::ALIAS.'.entity = :entity')
            ->andWhere(self::ALIAS.'.favorite = :favorite')
            ->setParameter('entity', $entite)
            ->setParameter('favorite', true)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Budget[]
     */
    public function findAllNotFavoriteByEntity(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.entity', 'entity')
            ->andWhere(self::ALIAS.'.entity = :entity')
            ->andWhere(self::ALIAS.'.favorite = :favorite')
            ->setParameter('entity', $entite)
            ->setParameter('favorite', false)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getDepositsSum(Budget $budget, Entite $entite): float
    {
        $queryBuilder = $this->createQueryBuilder('b')
            ->select('SUM(e.amount) as total')
            ->leftJoin('b.expenses', 'e')
            ->where('b.id = :budgetId')
            ->andWhere('e.amount > 0')
            ->andWhere('b.entity = :entite')
            ->setParameter('budgetId', $budget->getId())
            ->setParameter('entite', $entite);

        $result = $queryBuilder
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }

    public function getWithdrawalsSum(Budget $budget, Entite $entite): float
    {
        $queryBuilder = $this->createQueryBuilder('b')
            ->select('ABS(SUM(e.amount)) as total')
            ->leftJoin('b.expenses', 'e')
            ->where('b.id = :budgetId')
            ->andWhere('e.amount < 0')
            ->andWhere('b.entity = :entite')
            ->setParameter('budgetId', $budget->getId())
            ->setParameter('entite', $entite);

        $result = $queryBuilder
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }
}
