<?php

namespace App\EventListener;

use App\Entity\Budget;
use App\Entity\Donation;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

/**
 * Listener pour invalider le cache des graphiques lors des modifications de budget/donation.
 * Invalidation immédiate pour assurer la cohérence des données.
 */
#[AsEntityListener(event: Events::postPersist, method: 'invalidateChartCache', entity: Budget::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'invalidateChartCache', entity: Budget::class)]
#[AsEntityListener(event: Events::postRemove, method: 'invalidateChartCache', entity: Budget::class)]
#[AsEntityListener(event: Events::postPersist, method: 'invalidateChartCache', entity: Donation::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'invalidateChartCache', entity: Donation::class)]
#[AsEntityListener(event: Events::postRemove, method: 'invalidateChartCache', entity: Donation::class)]
class ChartCacheInvalidationListener
{
    public function __construct(
        private readonly TagAwareCacheInterface $cache,
    ) {
    }

    /**
     * Invalide le cache des graphiques pour l'entité concernée.
     *
     * @param LifecycleEventArgs<EntityManagerInterface> $event
     */
    public function invalidateChartCache(object $entity, LifecycleEventArgs $event): void
    {
        if (!($entity instanceof Budget) && !($entity instanceof Donation)) {
            return;
        }

        // Récupérer l'entité liée (Budget et Donation ont une relation avec Entite)
        $entite = null;
        if ($entity instanceof Budget) {
            $entite = $entity->getEntity();
        } elseif ($entity instanceof Donation) {
            $entite = $entity->getWorship()?->getEntity();
        }

        if (!$entite) {
            return;
        }

        // Invalider tous les caches liés à cette entité
        $this->cache->invalidateTags([
            'chart_data',
            'entite_'.$entite->getId(),
            $entity instanceof Budget ? 'budget_data' : 'donation_data',
        ]);
    }
}
