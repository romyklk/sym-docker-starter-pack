<?php

namespace App\Service\Contribution;

use App\DTO\ContributionFilterDTO;
use Psr\Cache\InvalidArgumentException;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

/**
 * Service de gestion du cache pour les contributions.
 */
final readonly class ContributionCacheService
{
    private const CACHE_TTL = 3600; // 1 heure
    private const CACHE_TAG_PREFIX = 'contributions_church_';
    private const CACHE_TAG_GLOBAL = 'contributions_global';

    public function __construct(
        private TagAwareCacheInterface $cache,
    ) {
    }

    /**
     * Met en cache les résultats de contributions filtrées.
     *
     * @param int $churchId ID
     *
     * @return mixed Données mises en cache
     */
    public function getCachedContributions(int $churchId, ContributionFilterDTO $filters, callable $callback): mixed
    {
        $cacheKey = $filters->getCacheKey($churchId);
        $tags = $this->getCacheTags($churchId);

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($callback, $tags) {
                $item->expiresAfter(self::CACHE_TTL);
                $item->tag($tags);

                return $callback();
            });
        } catch (InvalidArgumentException $e) {
            return $callback();
        }
    }

    /**
     * Met en cache les statistiques d'une église.
     *
     * @param int $churchId ID
     *
     * @return array<string, mixed> Statistiques mises en cache
     */
    public function getCachedStats(int $churchId, callable $callback): array
    {
        $cacheKey = sprintf('contribution_stats_church_%d', $churchId);
        $tags = $this->getCacheTags($churchId);

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($callback, $tags) {
                $item->expiresAfter(self::CACHE_TTL);
                $item->tag($tags);

                return $callback();
            });
        } catch (InvalidArgumentException $e) {
            return $callback();
        }
    }

    /**
     * Invalide le cache pour une église spécifique.
     */
    public function invalidateChurchCache(int $churchId): void
    {
        try {
            $tag = self::CACHE_TAG_PREFIX.$churchId;
            $this->cache->invalidateTags([$tag]);
        } catch (InvalidArgumentException $e) {
            // Log l'erreur si nécessaire, mais ne pas faire échouer l'opération
        }
    }

    /**
     * Invalide tout le cache des contributions.
     */
    public function invalidateAllContributionsCache(): void
    {
        try {
            $this->cache->invalidateTags([self::CACHE_TAG_GLOBAL]);
        } catch (InvalidArgumentException $e) {
            // Log l'erreur si nécessaire
        }
    }

    /**
     * Efface complètement le cache des contributions pour une église.
     */
    public function clearChurchCache(int $churchId): void
    {
        try {
            $this->invalidateChurchCache($churchId);

            $prefix = sprintf('contributions_church_%d_', $churchId);
            $this->cache->delete($prefix.'*');
        } catch (InvalidArgumentException $e) {
            // Gestion d'erreur silencieuse
        }
    }

    /**
     * Obtient les statistiques du cache pour debug.
     *
     * @return array<string, mixed>
     */
    public function getCacheStats(int $churchId): array
    {
        return [
            'cache_enabled' => true, // TagAwareCacheInterface est injecté
            'church_cache_tag' => self::CACHE_TAG_PREFIX.$churchId,
            'ttl_seconds' => self::CACHE_TTL,
            'ttl_human' => gmdate('H:i:s', self::CACHE_TTL),
        ];
    }

    /**
     * Génère les tags de cache pour une église.
     *
     * @return array<int, string>
     */
    private function getCacheTags(int $churchId): array
    {
        return [
            self::CACHE_TAG_PREFIX.$churchId,
            self::CACHE_TAG_GLOBAL,
        ];
    }
}
