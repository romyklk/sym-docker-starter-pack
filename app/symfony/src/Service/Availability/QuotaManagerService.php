<?php

namespace App\Service\Availability;

use App\Entity\Entite;
use App\Entity\EntiteDuplicationQuota;
use App\Entity\Packaging;
use App\Entity\Subscription;
use App\Enum\DuplicationQuotaEnum;
use App\Enum\StateSubscriptionEnum;
use App\Repository\EntiteDuplicationQuotaRepository;
use Doctrine\ORM\EntityManagerInterface;

class QuotaManagerService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EntiteDuplicationQuotaRepository $quotaRepository,
    ) {
    }

    /**
     * Récupère ou crée le quota pour le mois courant d'une entité.
     */
    public function getCurrentMonthQuota(Entite $entite): EntiteDuplicationQuota
    {
        $currentMonthYear = $this->getCurrentMonthYear();

        $quota = $this->quotaRepository->findOneBy([
            'entite' => $entite,
            'monthYear' => $currentMonthYear,
        ]);

        if (!$quota) {
            $quota = $this->createQuotaForCurrentMonth($entite);
        }

        return $quota;
    }

    /**
     * Vérifie si l'entité peut dupliquer le nombre d'événements demandé.
     */
    public function canDuplicate(Entite $entite, int $requestedCount): bool
    {
        $quota = $this->getCurrentMonthQuota($entite);

        return $quota->canDuplicate($requestedCount);
    }

    /**
     * Calcule le nombre maximum d'événements qu'on peut dupliquer.
     */
    public function getMaxDuplicatable(Entite $entite, int $requestedCount): int
    {
        $quota = $this->getCurrentMonthQuota($entite);

        return min($requestedCount, $quota->getRemainingDuplications());
    }

    /**
     * MÉTHODE CRITIQUE: Consomme le quota en s'assurant de ne jamais dépasser la limite.
     */
    public function consumeQuota(Entite $entite, int $consumedCount): void
    {
        if ($consumedCount <= 0) {
            return;
        }

        $quota = $this->getCurrentMonthQuota($entite);

        // SÉCURITÉ: Ne jamais dépasser le quota maximum
        $remainingQuota = $quota->getRemainingDuplications();
        $actualConsumed = min($consumedCount, $remainingQuota);

        if ($actualConsumed > 0) {
            $quota->addUsedDuplications($actualConsumed);
            $this->entityManager->persist($quota);
            $this->entityManager->flush();
        }
    }

    /**
     * Récupère les informations du quota pour affichage.
     *
     * @return array{used: int, max: int, remaining: int, isExhausted: bool, monthYear: string}
     */
    public function getQuotaInfo(Entite $entite): array
    {
        $quota = $this->getCurrentMonthQuota($entite);

        return [
            'used' => $quota->getUsedDuplications(),
            'max' => $quota->getMaxDuplications(),
            'remaining' => $quota->getRemainingDuplications(),
            'isExhausted' => $quota->isQuotaExhausted(),
            'monthYear' => $quota->getMonthYear(),
        ];
    }

    /**
     * Crée un nouveau quota pour le mois courant.
     */
    private function createQuotaForCurrentMonth(Entite $entite): EntiteDuplicationQuota
    {
        $maxDuplications = $this->getMaxDuplicationsFromPackaging($entite);

        $quota = new EntiteDuplicationQuota();
        $quota->setEntite($entite);
        $quota->setMonthYear($this->getCurrentMonthYear());
        $quota->setUsedDuplications(0);
        $quota->setMaxDuplications($maxDuplications);

        $this->entityManager->persist($quota);
        $this->entityManager->flush();

        return $quota;
    }

    /**
     * Récupère le quota maximum depuis le packaging de l'entité.
     */
    private function getMaxDuplicationsFromPackaging(Entite $entite): int
    {
        $packaging = $this->getEntityPackaging($entite);

        return $packaging?->getMaxDuplicationsPerMonth() ?? DuplicationQuotaEnum::getDefault()->value;
    }

    /**
     * Récupère le packaging actif pour une entité.
     */
    private function getEntityPackaging(Entite $entite): ?Packaging
    {
        $organization = $entite->getOrganization();
        if (!$organization) {
            return null;
        }

        $activeSubscription = $organization->getSubscriptions()
            ->filter(function (Subscription $subscription) {
                return StateSubscriptionEnum::ACTIVE === $subscription->getStatus();
            })
            ->first();

        return $activeSubscription ? $activeSubscription->getPackaging() : null;
    }

    /**
     * Génère la chaîne month-year pour le mois courant.
     */
    private function getCurrentMonthYear(): string
    {
        return (new \DateTimeImmutable())->format('Y-m');
    }
}
