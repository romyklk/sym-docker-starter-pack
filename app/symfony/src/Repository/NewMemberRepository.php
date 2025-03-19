<?php

namespace App\Repository;

use App\Entity\NewMember;
use App\Entity\Worship;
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

    /**
     * @return NewMember[]
     */
    public function getByWorship(Worship $worship): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.worship', 'worship')
            ->leftJoin('worship.entity', 'entity')
            ->andWhere('worship = :worship')
            ->setParameter('worship', $worship)
            ->getQuery()
            ->getResult();
    }
}
