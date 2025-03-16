<?php

namespace App\Repository;

use App\Entity\LinkRegisterGroup;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LinkRegisterGroup>
 */
class LinkRegisterGroupRepository extends ServiceEntityRepository
{
    public const ALIAS = 'link_register_group';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkRegisterGroup::class);
    }
}
