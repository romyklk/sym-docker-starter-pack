<?php

namespace App\Repository;

use App\Entity\Budget;
use App\Entity\Entite;
use App\Entity\Expense;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Expense>
 */
class ExpenseRepository extends ServiceEntityRepository
{
    public const ALIAS = 'expense';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Expense::class);
    }

    /**
     * @return Expense[]
     */
    public function getByBudget(Budget $budget): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.budget', 'budget')
            ->andWhere(self::ALIAS.'.budget = :budget')
            ->setParameter('budget', $budget)
            ->getQuery()
            ->getResult();
    }

    public function getTotalExpensesByBudget(Budget $budget, Entite $entite): float
    {
        $queryBuilder = $this->createQueryBuilder('e')
            ->select('SUM(e.amount) as total')
            ->join('e.budget', 'b')
            ->where('e.budget = :budget')
            ->andWhere('b.entity = :entite')
            ->setParameter('budget', $budget)
            ->setParameter('entite', $entite);

        $result = $queryBuilder
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? (float) $result : 0.0;
    }
}
