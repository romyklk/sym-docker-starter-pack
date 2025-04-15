<?php

namespace App\Repository;

use App\Entity\GroupMemberList;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public const ALIAS = 'user';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Find users by entity that are not already in a specific group.
     *
     * @param mixed $entiteId ID 
     * @param mixed $groupId  The group ID to exclude existing members from
     *
     * @return QueryBuilder
     */
    public function findByEntiteNotInGroupQueryBuilder($entiteId, $groupId)
    {
        return $this->createQueryBuilder('u')
            ->leftJoin(GroupMemberList::class, 'gml', 'WITH', 'gml.member = u.id AND gml.groupe = :groupId')
            ->where('u.entite = :entite')
            ->andWhere('gml.id IS NULL')
            ->setParameter('entite', $entiteId)
            ->setParameter('groupId', $groupId)
            ->orderBy('u.lastName', 'ASC');
    }
}
