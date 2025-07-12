<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\Packaging;
use App\Repository\PackagingRepository;

class PackagingManager
{
    public function __construct(private readonly PackagingRepository $packagingRepository)
    {
    }

    /**
     * @return Packaging[]
     */
    public function getAllPackagings(): array
    {
        return $this->packagingRepository->getAllPackagings();
    }

    public function getPackagingById(string $id): ?Packaging
    {
        return $this->packagingRepository->find($id);
    }

    /**
     * Get monthly packagings with caching strategy.
     *
     * @return Packaging[]
     */
    public function getMonthlyPackagings(): array
    {
        return $this->packagingRepository->getMonthlyPackagings();
    }

    /**
     * Get yearly packagings with caching strategy.
     *
     * @return Packaging[]
     */
    public function getYearlyPackagings(): array
    {
        return $this->packagingRepository->getYearlyPackagings();
    }

    /**
     * Get packagings by billing type with optimized query.
     *
     * @param string $billingType 'monthly' or 'yearly'
     *
     * @return Packaging[]
     */
    public function getPackagingsByBillingType(string $billingType): array
    {
        return $this->packagingRepository->getPackagingsByBillingType($billingType);
    }
}
