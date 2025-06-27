<?php

namespace App\Repository;

use App\Entity\Packaging;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Packaging>
 */
class PackagingRepository extends ServiceEntityRepository
{
    public const ALIAS = 'packaging';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Packaging::class);
    }

    /**
     * @return Packaging[]
     */
    public function getAllPackagings(): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS.'.state = :state')
            ->setParameter('state', 'active')
            ->getQuery()
            ->getResult();
    }
}
