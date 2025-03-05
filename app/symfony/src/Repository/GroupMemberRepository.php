<?php

namespace App\Repository;

use App\Entity\Entite;
use App\Entity\GroupMember;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GroupMember>
 */
class GroupMemberRepository extends ServiceEntityRepository
{
    public const ALIAS = 'group_member';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GroupMember::class);
    }

    /**
     * @return GroupMember[]
     */
    public function listGroupByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.entite', 'entite')
            ->where('entite = :entity')
            ->setParameter('entity', $entite)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param \App\Entity\Entite $entite
     * @param string $name
     * @return bool
     */
    public function ifNameGroupIsAlreadyUsed(Entite $entite, string $name): bool
    {
        return (bool) $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.entite', 'entite')
            ->where('entite = :entity')
            ->andWhere(self::ALIAS . '.name = :name')
            ->setParameter('entity', $entite)
            ->setParameter('name', $name)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
