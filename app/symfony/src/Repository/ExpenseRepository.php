<?php

namespace App\Repository;

use App\Entity\Budget;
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
}
