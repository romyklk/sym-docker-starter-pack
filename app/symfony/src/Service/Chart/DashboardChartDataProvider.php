<?php

namespace App\Service\Chart;

use App\Entity\User;
use App\Repository\EntiteRepository;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Fournisseur de données pour les graphiques du dashboard avec cache optimisé pour un TTL de 5min.
 */
class DashboardChartDataProvider implements ChartDataProviderInterface
{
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
        'Déc',
    ];

    public function __construct(
        private readonly EntiteRepository $entiteRepository,
        private readonly CacheInterface $cache,
    ) {
    }

    public function getMonthlyBudgetData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return $this->getEmptyCurrentYearData();
        }

        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        $maxMonth = ($targetYear === $currentYear) ? $currentMonth : 12;

        $cacheKey = sprintf('chart_budget_%d_%d_%d', $entite->getId(), $targetYear, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear, $maxMonth) {
            $item->expiresAfter(30);

            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            $data = $this->entiteRepository->calculateMonthlyBudgetDataBatch($entite, $targetYear, $maxMonth);

            return [
                'labels' => $labels,
                'data' => $data,
            ];
        });
    }

    public function getMonthlyDonationData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return $this->getEmptyCurrentYearData();
        }

        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        $maxMonth = ($targetYear === $currentYear) ? $currentMonth : 12;

        $cacheKey = sprintf('chart_donations_%d_%d_%d', $entite->getId(), $targetYear, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear, $maxMonth) {
            $item->expiresAfter(30);

            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            $data = $this->entiteRepository->calculateMonthlyDonationDataBatch($entite, $targetYear, $maxMonth);

            return [
                'labels' => $labels,
                'data' => $data,
            ];
        });
    }

    public function getAnalyticsData(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return [
                'labels' => ['Budgets', 'Donations'],
                'data' => [0, 0],
                'colors' => ['#9e6de0', '#fec400'],
            ];
        }

        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        $cacheKey = sprintf('chart_analytics_%d_%d', $entite->getId(), $targetYear);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear) {
            $item->expiresAfter(30);

            $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $targetYear);
            $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $targetYear);

            return [
                'labels' => ['Budgets', 'Donations'],
                'data' => [$totalBudget, $totalDonations],
                'colors' => ['#9e6de0', '#fec400'],
            ];
        });
    }

    /**
     * Récupère les années disponibles dans la base de données pour une entité.
     *
     * @return array<int> Liste des années disponibles triées par ordre décroissant
     */
    public function getAvailableYears(User $user): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return [(int) date('Y')];
        }

        $cacheKey = sprintf('chart_available_years_%d', $entite->getId());

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite) {
            $item->expiresAfter(3600);

            return $this->entiteRepository->getAvailableYears($entite);
        });
    }

    /**
     * Récupère les données des graphiques pour une année spécifique.
     *
     * @return array{budget: array{labels: array<string>, data: array<float>}, donation: array{labels: array<string>, data: array<float>}, analytics: array{labels: array<string>, data: array<float>, colors: array<string>}}
     */
    public function getDataForYear(User $user, int $year): array
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return [
                'budget' => $this->getEmptyYearData($year),
                'donation' => $this->getEmptyYearData($year),
                'analytics' => [
                    'labels' => ['Budgets', 'Donations'],
                    'data' => [0, 0],
                    'colors' => ['#9e6de0', '#fec400'],
                ],
            ];
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        $maxMonth = ($year === $currentYear) ? $currentMonth : 12;

        $cacheKey = sprintf('chart_year_data_%d_%d_%d', $entite->getId(), $year, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $year, $maxMonth) {
            $item->expiresAfter(30);

            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            $budgetData = $this->entiteRepository->calculateMonthlyBudgetDataBatch($entite, $year, $maxMonth);
            $donationData = $this->entiteRepository->calculateMonthlyDonationDataBatch($entite, $year, $maxMonth);

            $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $year);
            $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $year);

            return [
                'budget' => [
                    'labels' => $labels,
                    'data' => $budgetData,
                ],
                'donation' => [
                    'labels' => $labels,
                    'data' => $donationData,
                ],
                'analytics' => [
                    'labels' => ['Budgets', 'Donations'],
                    'data' => [$totalBudget, $totalDonations],
                    'colors' => ['#9e6de0', '#fec400'],
                ],
            ];
        });
    }

    /**
     * Invalide le cache des graphiques pour une entité donnée.
     */
    public function invalidateCache(User $user): void
    {
        $entite = $user->getEntite();
        if (!$entite) {
            return;
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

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
            'data' => array_fill(0, $currentMonth, 0.0),
        ];
    }

    /**
     * Retourne des données vides pour une année donnée.
     *
     * @return array{labels: array<string>, data: array<float>}
     */
    private function getEmptyYearData(int $year): array
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        $maxMonth = ($year === $currentYear) ? $currentMonth : 12;

        return [
            'labels' => array_slice(self::MONTH_LABELS, 0, $maxMonth),
            'data' => array_fill(0, $maxMonth, 0.0),
        ];
    }
}
