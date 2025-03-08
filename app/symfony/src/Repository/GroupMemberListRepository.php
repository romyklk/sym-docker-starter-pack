<?php

namespace App\Repository;

use App\Entity\GroupMember;
use App\Entity\GroupMemberList;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<GroupMemberList>
 */
class GroupMemberListRepository extends ServiceEntityRepository
{
    public const ALIAS = 'group_member_list';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GroupMemberList::class);
    }

    /**
     * @return GroupMemberList[]
     */
    public function listMemberByGroup(GroupMember $group): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.groupe', 'groupe')
            ->where('groupe = :groupe')
            ->setParameter('groupe', $group)
            ->getQuery()
            ->getResult();
    }

    public function ifMemberIsset(GroupMember $groupMember, User $member): ?GroupMemberList
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.groupe', 'g')
            ->leftJoin(self::ALIAS.'.member', 'm')
            ->andWhere('g.id = :group')
            ->andWhere('m.id = :member')
            ->setParameter('group', $groupMember->getId())
            ->setParameter('member', $member->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }
}
