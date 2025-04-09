<?php

namespace App\Repository;

use App\Entity\Invite;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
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

    /**
     * @return array<int, Invite>
     */
    public function findByEntityId(int $entityId): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.worship', 'w')
            ->join('w.entity', 'e')
            ->where('e.id = :entityId')
            ->setParameter('entityId', $entityId)
            ->orderBy('i.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int                  $entityId ID
     * @param array<string, mixed> $filters
     */
    public function findByFilters(int $entityId, array $filters = []): QueryBuilder
    {
        $qb = $this->createQueryBuilder('i')
            ->join('i.worship', 'w')
            ->join('w.entity', 'e')
            ->where('e.id = :entityId')
            ->setParameter('entityId', $entityId)
            ->orderBy('i.createdAt', 'DESC');

        if (!empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $qb->andWhere('i.lastName LIKE :search OR i.firstName LIKE :search OR w.name LIKE :search')
               ->setParameter('search', $search);
        }

        if (!empty($filters['type'])) {
            $qb->andWhere('i.type = :type')
               ->setParameter('type', $filters['type']);
        }

        if (!empty($filters['worship'])) {
            $qb->andWhere('w.id = :worshipId')
               ->setParameter('worshipId', $filters['worship']);
        }

        return $qb;
    }
}
