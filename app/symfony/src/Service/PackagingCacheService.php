<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Packaging;
use App\Manager\PackagingManager;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Service de cache pour les forfaits avec optimisation des performances.
 */
class PackagingCacheService
{
    private const CACHE_TTL = 3600; // 1 heure
    private const CACHE_KEY_MONTHLY = 'packaging.monthly';
    private const CACHE_KEY_YEARLY = 'packaging.yearly';

    public function __construct(
        private readonly CacheInterface $cache,
        private readonly PackagingManager $packagingManager,
    ) {
    }

    /**
     * Récupère les forfaits mensuels avec mise en cache.
     *
     * @return Packaging[]
     */
    public function getMonthlyPackagings(): array
    {
        return $this->cache->get(self::CACHE_KEY_MONTHLY, function (ItemInterface $item): array {
            $item->expiresAfter(self::CACHE_TTL);

            return $this->packagingManager->getMonthlyPackagings();
        });
    }

    /**
     * Récupère les forfaits annuels avec mise en cache.
     *
     * @return Packaging[]
     */
    public function getYearlyPackagings(): array
    {
        return $this->cache->get(self::CACHE_KEY_YEARLY, function (ItemInterface $item): array {
            $item->expiresAfter(self::CACHE_TTL);

            return $this->packagingManager->getYearlyPackagings();
        });
    }

    /**
     * Récupère les forfaits par type de facturation avec cache.
     *
     * @param string $billingType 'monthly' ou 'yearly'
     *
     * @return Packaging[]
     */
    public function getPackagingsByBillingType(string $billingType): array
    {
        return match ($billingType) {
            'monthly' => $this->getMonthlyPackagings(),
            'yearly' => $this->getYearlyPackagings(),
            default => $this->packagingManager->getAllPackagings(),
        };
    }

    /**
     * Invalide le cache.
     */
    public function invalidateCache(): void
    {
        $this->cache->delete(self::CACHE_KEY_MONTHLY);
        $this->cache->delete(self::CACHE_KEY_YEARLY);
    }
}
