<?php

namespace App\Repository;

use App\Entity\EmailOperator;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmailOperator>
 */
class EmailOperatorRepository extends ServiceEntityRepository
{
    public const string ALIAS = 'emailOperator';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmailOperator::class);
    }
}
