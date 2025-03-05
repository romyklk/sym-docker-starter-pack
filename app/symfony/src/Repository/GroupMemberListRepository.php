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
            ->leftJoin(self::ALIAS . '.groupe', 'group')
            ->where('group = :group')
            ->setParameter('group', $group)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param \App\Entity\GroupMember $groupMember
     * @param \App\Entity\User $member
     * @return \App\Entity\GroupMemberList|null
     */
    public function ifMemberIsset(GroupMember $groupMember, User $member): ?GroupMemberList
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS . '.groupe', 'group')
            ->leftJoin(self::ALIAS . '.member', 'member')
            ->where('group = :group')
            ->andWhere('member = :member')
            ->setParameter('group', $groupMember)
            ->setParameter('member', $member)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
