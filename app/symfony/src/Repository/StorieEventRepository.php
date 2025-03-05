<?php

namespace App\Repository;

use App\Entity\StorieEvent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StorieEvent>
 */
class StorieEventRepository extends ServiceEntityRepository
{
    public const ALIAS = 'storie_event';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StorieEvent::class);
    }
}
