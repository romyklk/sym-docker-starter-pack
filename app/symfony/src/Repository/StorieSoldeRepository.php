<?php

namespace App\Repository;

use App\Entity\StorieSolde;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StorieSolde>
 */
class StorieSoldeRepository extends ServiceEntityRepository
{
    public const ALIAS = 'storie_solde';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StorieSolde::class);
    }
}
