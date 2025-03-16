<?php

namespace App\Repository;

use App\Entity\Worship;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Worship>
 */
class WorshipRepository extends ServiceEntityRepository
{
    public const ALIAS = 'worship';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Worship::class);
    }
}
