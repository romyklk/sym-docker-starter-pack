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
            ->where(self::ALIAS . '.state = :state')
            ->setParameter('state', 'active')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get monthly packagings (without "Annuel" in name) with eager loading.
     * 
     * @return Packaging[]
     */
    public function getMonthlyPackagings(): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS . '.state = :state')
            ->andWhere(self::ALIAS . '.name NOT LIKE :annuel')
            ->setParameter('state', 'active')
            ->setParameter('annuel', '%Annuel%')
            ->orderBy(self::ALIAS . '.price', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get yearly packagings (with "Annuel" in name) with eager loading.
     * 
     * @return Packaging[]
     */
    public function getYearlyPackagings(): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->where(self::ALIAS . '.state = :state')
            ->andWhere(self::ALIAS . '.name LIKE :annuel')
            ->setParameter('state', 'active')
            ->setParameter('annuel', '%Annuel%')
            ->orderBy(self::ALIAS . '.price', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get packagings by billing type for caching strategy.
     * 
     * @param string $billingType 'monthly' or 'yearly'
     * @return Packaging[]
     */
    public function getPackagingsByBillingType(string $billingType): array
    {
        return match ($billingType) {
            'monthly' => $this->getMonthlyPackagings(),
            'yearly' => $this->getYearlyPackagings(),
            default => $this->getAllPackagings()
        };
    }
}
