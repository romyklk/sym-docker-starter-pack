<?php

namespace App\EventListener;

use App\Entity\Contribution;
use App\Service\Contribution\ContributionCacheService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

/**
 * Listener pour l'invalidation automatique du cache des contributions.
 */
#[AsEntityListener(event: Events::postPersist, method: 'onContributionChanged', entity: Contribution::class)]
#[AsEntityListener(event: Events::postUpdate, method: 'onContributionChanged', entity: Contribution::class)]
#[AsEntityListener(event: Events::postRemove, method: 'onContributionChanged', entity: Contribution::class)]
final readonly class ContributionCacheInvalidationListener
{
    public function __construct(
        private ContributionCacheService $cacheService,
    ) {
    }

    /**
     * Invalidation automatique du cache lors de changements.
     *
     * @param LifecycleEventArgs<\Doctrine\ORM\EntityManagerInterface> $event
     */
    public function onContributionChanged(Contribution $contribution, LifecycleEventArgs $event): void
    {
        $church = $contribution->getChurch();

        if (null === $church) {
            $this->cacheService->invalidateAllContributionsCache();

            return;
        }
        $this->cacheService->invalidateChurchCache($church->getId());
    }
}
