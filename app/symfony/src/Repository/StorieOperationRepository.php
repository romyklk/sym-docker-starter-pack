<?php

namespace App\Repository;

use App\Entity\StorieOperation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StorieOperation>
 */
class StorieOperationRepository extends ServiceEntityRepository
{
    public const ALIAS = 'storie_operation';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StorieOperation::class);
    }
}
