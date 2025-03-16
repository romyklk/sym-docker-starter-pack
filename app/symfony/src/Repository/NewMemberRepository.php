<?php

namespace App\Repository;

use App\Entity\NewMember;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NewMember>
 */
class NewMemberRepository extends ServiceEntityRepository
{
    public const ALIAS = 'new_member';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NewMember::class);
    }
}
