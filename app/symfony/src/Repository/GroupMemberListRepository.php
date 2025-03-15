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

    /**
     * @return array<string, int>
     */
    public function getGroupStatistics(GroupMember $group): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                COUNT(DISTINCT gml.id) as total_members,
                COUNT(DISTINCT CASE WHEN u.enabled = 1 THEN gml.id END) as active_members,
                COUNT(DISTINCT CASE WHEN gml.created_at >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY) THEN gml.id END) as new_members,
                COUNT(DISTINCT CASE WHEN u.gender = \'M\' THEN gml.id END) as men_count,
                COUNT(DISTINCT CASE WHEN u.gender = \'F\' THEN gml.id END) as women_count
            FROM group_member_list gml
            LEFT JOIN user u ON gml.member_id = u.id
            WHERE gml.groupe_id = :groupId
            GROUP BY gml.groupe_id
        ';

        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery(['groupId' => $group->getId()]);

        return $result->fetchAssociative() ?: [
            'total_members' => 0,
            'active_members' => 0,
            'new_members' => 0,
            'men_count' => 0,
            'women_count' => 0,
        ];
    }

    /**
     * @return array<int, GroupMemberList>
     */
    public function getMembersWithStats(GroupMember $group): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS, 'm')
            ->leftJoin(self::ALIAS.'.groupe', 'g')
            ->leftJoin(self::ALIAS.'.member', 'm')
            ->where('g = :groupe')
            ->setParameter('groupe', $group)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array<int, int>
     */
    public function getMembershipGrowth(GroupMember $group): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT 
                MONTH(gml.created_at) as month,
                COUNT(gml.id) as member_count
            FROM group_member_list gml
            WHERE gml.groupe_id = :groupId
            AND YEAR(gml.created_at) = YEAR(CURRENT_DATE())
            GROUP BY MONTH(gml.created_at)
            ORDER BY month ASC
        ';

        $stmt = $conn->prepare($sql);
        $result = $stmt->executeQuery(['groupId' => $group->getId()]);

        $monthlyData = array_fill(1, 12, 0);

        while ($row = $result->fetchAssociative()) {
            $monthlyData[$row['month']] = (int) $row['member_count'];
        }

        return array_values($monthlyData);
    }
}
