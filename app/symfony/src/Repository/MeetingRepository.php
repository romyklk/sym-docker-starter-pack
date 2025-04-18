<?php

namespace App\Repository;

use App\Entity\Entite;
use App\Entity\Meeting;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Meeting>
 */
class MeetingRepository extends ServiceEntityRepository
{
    public const ALIAS = 'meeting';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meeting::class);
    }

    /**
     * @return Meeting[] Returns an array of Meeting objects
     */
    public function getByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.entite', 'entity')
            ->andWhere('entity = :entite')
            ->setParameter('entite', $entite)
            ->getQuery()
            ->getResult();
    }
}
