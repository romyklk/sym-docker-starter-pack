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

        // Récupérer les années disponibles directement via le repository (éviter récursion)
        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        // Pour l'année courante, afficher seulement jusqu'au mois actuel
        // Pour les années passées, afficher tous les mois
        $maxMonth = ($targetYear === $currentYear) ? $currentMonth : 12;

        // Cache key unique par entité, année et mois
        $cacheKey = sprintf('chart_budget_%d_%d_%d', $entite->getId(), $targetYear, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear, $maxMonth) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Afficher seulement les mois jusqu'au mois actuel inclus (si année courante)
            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            // OPTIMISATION: 1 seule requête au lieu de 7 requêtes individuelles
            $data = $this->entiteRepository->calculateMonthlyBudgetDataBatch($entite, $targetYear, $maxMonth);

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

        // Récupérer les années disponibles directement via le repository (éviter récursion)
        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n'); // 1-12

        // Pour l'année courante, afficher seulement jusqu'au mois actuel
        // Pour les années passées, afficher tous les mois
        $maxMonth = ($targetYear === $currentYear) ? $currentMonth : 12;

        // Cache key unique par entité, année et mois
        $cacheKey = sprintf('chart_donations_%d_%d_%d', $entite->getId(), $targetYear, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear, $maxMonth) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Afficher seulement les mois jusqu'au mois actuel inclus (si année courante)
            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            // OPTIMISATION: 1 seule requête au lieu de 7 requêtes individuelles
            $data = $this->entiteRepository->calculateMonthlyDonationDataBatch($entite, $targetYear, $maxMonth);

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

        // Récupérer les années disponibles directement via le repository (éviter récursion)
        $availableYears = $this->entiteRepository->getAvailableYears($entite);
        $targetYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y');

        // Cache key unique par entité et année
        $cacheKey = sprintf('chart_analytics_%d_%d', $entite->getId(), $targetYear);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $targetYear) {
            // TTL: 30 secondes pour test - permet de voir les changements rapidement
            $item->expiresAfter(30);

            // Calcul des totaux annuels - seulement Budget et Donations
            $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $targetYear);
            $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $targetYear);

            return [
                'labels' => ['Budgets', 'Donations'],
                'data' => [$totalBudget, $totalDonations],
                'colors' => ['#9e6de0', '#fec400']
            ];
        });
    }

    /**
     * Récupère les années disponibles dans la base de données pour une entité.
     *
     * @param User $user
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
            // TTL plus long pour les années disponibles (1 heure)
            $item->expiresAfter(3600);

            return $this->entiteRepository->getAvailableYears($entite);
        });
    }

    /**
     * Récupère les données des graphiques pour une année spécifique.
     *
     * @param User $user
     * @param int $year
     * @return array{budget: array, donation: array, analytics: array}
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
                    'colors' => ['#9e6de0', '#fec400']
                ]
            ];
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        // Pour l'année courante, afficher seulement jusqu'au mois actuel
        // Pour les années passées, afficher tous les mois
        $maxMonth = ($year === $currentYear) ? $currentMonth : 12;

        $cacheKey = sprintf('chart_year_data_%d_%d_%d', $entite->getId(), $year, $maxMonth);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($entite, $year, $maxMonth) {
            // TTL: 30 secondes pour test
            $item->expiresAfter(30);

            $labels = array_slice(self::MONTH_LABELS, 0, $maxMonth);

            // Récupération des données batch
            $budgetData = $this->entiteRepository->calculateMonthlyBudgetDataBatch($entite, $year, $maxMonth);
            $donationData = $this->entiteRepository->calculateMonthlyDonationDataBatch($entite, $year, $maxMonth);

            // Calcul des totaux annuels
            $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $year);
            $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $year);

            return [
                'budget' => [
                    'labels' => $labels,
                    'data' => $budgetData
                ],
                'donation' => [
                    'labels' => $labels,
                    'data' => $donationData
                ],
                'analytics' => [
                    'labels' => ['Budgets', 'Donations'],
                    'data' => [$totalBudget, $totalDonations],
                    'colors' => ['#9e6de0', '#fec400']
                ]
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

    /**
     * Retourne des données vides pour une année donnée.
     *
     * @param int $year
     * @return array{labels: array<string>, data: array<float>}
     */
    private function getEmptyYearData(int $year): array
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');

        // Pour l'année courante, afficher seulement jusqu'au mois actuel
        // Pour les années passées, afficher tous les mois
        $maxMonth = ($year === $currentYear) ? $currentMonth : 12;

        return [
            'labels' => array_slice(self::MONTH_LABELS, 0, $maxMonth),
            'data' => array_fill(0, $maxMonth, 0.0)
        ];
    }
}
