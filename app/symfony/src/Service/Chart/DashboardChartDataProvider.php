<?php

namespace App\Service\Chart;

use App\Entity\User;
use App\Repository\EntiteRepository;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Fournisseur de données pour les graphiques du dashboard avec cache optimisé.
 * TTL: 5 minutes pour équilibrer performance et fraîcheur des données.
 */
class DashboardChartDataProvider implements ChartDataProviderInterface
{
    /**
     * Mois en français abrégé.
     */
    private const MONTH_LABELS = [
        'Jan',
        'Fév',
        'Mar',
        'Avr',
        'Mai',
        'Juin',
        'Juil',
        'Août',
        'Sep',
        'Oct',
        'Nov',
        'Déc'
    ];

    public function __construct(
        private readonly EntiteRepository $entiteRepository,
        private readonly CacheInterface $cache
    ) {}

    /**
     * {@inheritDoc}
     */
    public function getMonthlyBudgetData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return $this->getEmptyCurrentYearData();
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        // Cache key unique par entité, année et mois
        $cacheKey = sprintf('chart_budget_%d_%d_%d', $entite->getId(), $currentYear, $currentMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $currentYear, $currentMonth) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Afficher seulement les mois jusqu'au mois actuel inclus
            $labels = array_slice(self::MONTH_LABELS, 0, $currentMonth);

            // OPTIMISATION: 1 seule requête au lieu de 7 requêtes individuelles
            $data = $this->entiteRepository->calculateMonthlyBudgetDataBatch($entite, $currentYear, $currentMonth);

            return [
                'labels' => $labels,
                'data' => $data
            ];
        });
    }

    /**
     * {@inheritDoc}
     */
    public function getMonthlyDonationData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return $this->getEmptyCurrentYearData();
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        // Cache key unique par entité, année et mois
        $cacheKey = sprintf('chart_donations_%d_%d_%d', $entite->getId(), $currentYear, $currentMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $currentYear, $currentMonth) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Afficher seulement les mois jusqu'au mois actuel inclus
            $labels = array_slice(self::MONTH_LABELS, 0, $currentMonth);

            // OPTIMISATION: 1 seule requête au lieu de 7 requêtes individuelles
            $data = $this->entiteRepository->calculateMonthlyDonationDataBatch($entite, $currentYear, $currentMonth);

            return [
                'labels' => $labels,
                'data' => $data
            ];
        });
    }

    /**
     * {@inheritDoc}
     */
    public function getAnalyticsData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return [
                'labels' => ['Budgets', 'Donations'],
                'data' => [0, 0],
                'colors' => ['#9e6de0', '#fec400']
            ];
        }

        $currentYear = (int) date('Y');

        // Cache key unique par entité et année
        $cacheKey = sprintf('chart_analytics_%d_%d', $entite->getId(), $currentYear);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $currentYear) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Calcul des totaux annuels - seulement Budget et Donations
            $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $currentYear);
            $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $currentYear);

            return [
                'labels' => ['Budgets', 'Donations'],
                'data' => [$totalBudget, $totalDonations],
                'colors' => ['#9e6de0', '#fec400']
            ];
        });
    }

    /**
     * Invalide le cache des graphiques pour une entité donnée.
     * Utile pour forcer la mise à jour immédiate après modification des données.
     */
    public function invalidateCache(User $user): void
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return;
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        // Supprimer les caches des graphiques
        $budgetCacheKey = sprintf('chart_budget_%d_%d_%d', $entite->getId(), $currentYear, $currentMonth);
        $donationCacheKey = sprintf('chart_donations_%d_%d_%d', $entite->getId(), $currentYear, $currentMonth);
        $analyticsCacheKey = sprintf('chart_analytics_%d_%d', $entite->getId(), $currentYear);

        $this->cache->delete($budgetCacheKey);
        $this->cache->delete($donationCacheKey);
        $this->cache->delete($analyticsCacheKey);
    }

    /**
     * Retourne des données vides pour les mois jusqu'au mois actuel inclus.
     *
     * @return array{labels: array<string>, data: array<float>}
     */
    private function getEmptyCurrentYearData(): array
    {
        $currentMonth = (int) date('n'); // 1-12

        return [
            'labels' => array_slice(self::MONTH_LABELS, 0, $currentMonth),
            'data' => array_fill(0, $currentMonth, 0.0)
        ];
    }
}
