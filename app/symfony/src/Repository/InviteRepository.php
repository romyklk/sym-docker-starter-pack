<?php

namespace App\Repository;

use App\Entity\Invite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Invite>
 */
class InviteRepository extends ServiceEntityRepository
{
    public const ALIAS = 'invite';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Invite::class);
    }
}
