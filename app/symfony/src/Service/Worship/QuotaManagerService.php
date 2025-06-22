<?php

namespace App\Service\Worship;

use App\Entity\Entite;
use App\Entity\EntiteDuplicationQuota;
use App\Entity\Packaging;
use App\Entity\Subscription;
use App\Enum\DuplicationQuotaEnum;
use App\Enum\StateSubscriptionEnum;
use App\Repository\EntiteDuplicationQuotaRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service de gestion des quotas de duplication de worship.
 * Utilise le même système de quota partagé que Availability.
 */
class QuotaManagerService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EntiteDuplicationQuotaRepository $quotaRepository,
    ) {}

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
     * Consomme le quota en s'assurant de ne jamais dépasser la limite.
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
     * Récupère les informations de quota pour affichage.
     *
     * @return array{used: int, max: int, remaining: int}
     */
    public function getQuotaInfo(Entite $entite): array
    {
        $quota = $this->getCurrentMonthQuota($entite);

        return [
            'used' => $quota->getUsedDuplications(),
            'max' => $quota->getMaxDuplications(),
            'remaining' => $quota->getRemainingDuplications(),
        ];
    }

    /**
     * Détermine le quota maximum basé sur le packaging/subscription de l'entité.
     */
    private function determineMaxDuplications(Entite $entite): int
    {
        $subscription = $entite->getActiveSubscription();

        if (!$subscription || $subscription->getState() !== StateSubscriptionEnum::ACTIVE) {
            return DuplicationQuotaEnum::DEFAULT_QUOTA;
        }

        $packaging = $subscription->getPackaging();

        return match ($packaging?->getName()) {
            'BASIC' => DuplicationQuotaEnum::BASIC_QUOTA,
            'PREMIUM' => DuplicationQuotaEnum::PREMIUM_QUOTA,
            'ENTERPRISE' => DuplicationQuotaEnum::ENTERPRISE_QUOTA,
            default => DuplicationQuotaEnum::DEFAULT_QUOTA,
        };
    }

    /**
     * Crée un nouveau quota pour le mois courant.
     */
    private function createQuotaForCurrentMonth(Entite $entite): EntiteDuplicationQuota
    {
        $quota = new EntiteDuplicationQuota();
        $quota->setEntite($entite);
        $quota->setMonthYear($this->getCurrentMonthYear());
        $quota->setUsedDuplications(0);
        $quota->setMaxDuplications($this->determineMaxDuplications($entite));

        $this->entityManager->persist($quota);
        $this->entityManager->flush();

        return $quota;
    }

    /**
     * Retourne la chaîne représentant le mois/année courant (format: YYYY-MM).
     */
    private function getCurrentMonthYear(): string
    {
        return date('Y-m');
    }
}
