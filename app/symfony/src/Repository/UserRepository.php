<?php

namespace App\Repository;

use App\Entity\GroupMemberList;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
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
     * @param mixed      $entiteId ID
     * @param int|string $groupId  Group ID
     *
     * @return QueryBuilder
     */
    public function findByEntiteNotInGroupQueryBuilder($entiteId, int|string $groupId)
    {
        return $this->createQueryBuilder('u')
            ->leftJoin(GroupMemberList::class, 'gml', 'WITH', 'gml.member = u.id AND gml.groupe = :groupId')
            ->where('u.entite = :entite')
            ->andWhere('gml.id IS NULL')
            ->setParameter('entite', $entiteId)
            ->setParameter('groupId', $groupId)
            ->orderBy('u.lastName', 'ASC');
    }

    /**
     * @param mixed  $entite    The entity
     * @param string $sortBy    Sort field
     * @param string $direction Sort direction
     */
    public function findByEntiteSorted($entite, string $sortBy = 'createdAt', string $direction = 'DESC'): Query
    {
        $allowedSortFields = [
            'createdAt' => 'u.createdAt',
            'lastName' => 'u.lastName',
            'firstName' => 'u.firstName',
            'fonction' => 'u.fonction',
            'city' => 'u.city',
            'enabled' => 'u.enabled',
        ];

        $allowedDirections = ['ASC', 'DESC'];

        if (!isset($allowedSortFields[$sortBy])) {
            $sortBy = 'createdAt';
        }

        if (!in_array(strtoupper($direction), $allowedDirections)) {
            $direction = 'DESC';
        }

        return $this->createQueryBuilder('u')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy($allowedSortFields[$sortBy], $direction)
            ->getQuery();
    }

    /**
     * @param mixed $entite The entity
     */
    public function findByEntite($entite): Query
    {
        return $this->createQueryBuilder('u')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy('u.createdAt', 'DESC')
            ->getQuery();
    }
}
