<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\ORM\QueryBuilder;
use App\Entity\GroupMemberList;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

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
     * Find users by entity that are not already in a specific group
     * 
     * @param mixed $entite
     * @param mixed $groupId The group ID to exclude existing members from
     * @return QueryBuilder
     */
    public function findByEntiteNotInGroupQueryBuilder($entite, $groupId)
    {
        // Utilisez la classe GroupMemberList importée
        return $this->createQueryBuilder('u')
            ->leftJoin(GroupMemberList::class, 'gml', 'WITH', 'gml.member = u.id AND gml.groupe = :groupId')
            ->where('u.entite = :entite')
            ->andWhere('gml.id IS NULL')
            ->setParameter('entite', $entite)
            ->setParameter('groupId', $groupId)
            ->orderBy('u.lastName', 'ASC');
    }

    // Keeping the original method for backward compatibility
    public function findByEntiteQueryBuilder($entite)
    {
        return $this->createQueryBuilder('u')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy('u.lastName', 'ASC');
    }
}
