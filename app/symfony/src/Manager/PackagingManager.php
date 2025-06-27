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
}
