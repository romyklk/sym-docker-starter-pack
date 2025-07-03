<?php

namespace App\Service\Chart;

use App\Entity\User;
use App\Repository\EntiteRepository;

/**
 * Fournisseur de données pour les graphiques du dashboard.
 * Respecte le principe de responsabilité unique (SRP).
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
        private readonly EntiteRepository $entiteRepository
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

        // Afficher seulement les mois jusqu'au mois actuel inclus
        $labels = array_slice(self::MONTH_LABELS, 0, $currentMonth);
        $data = [];

        for ($month = 1; $month <= $currentMonth; $month++) {
            $data[] = $this->entiteRepository->calculateTotalBudgetForMonth($entite, $currentYear, $month);
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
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

        // Afficher seulement les mois jusqu'au mois actuel inclus
        $labels = array_slice(self::MONTH_LABELS, 0, $currentMonth);
        $data = [];

        for ($month = 1; $month <= $currentMonth; $month++) {
            $data[] = $this->entiteRepository->calculateTotalDonationsForMonth($entite, $currentYear, $month);
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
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
                'colors' => ['#8b5cf6', '#f59e0b']
            ];
        }

        $currentYear = (int) date('Y');

        // Calcul des totaux annuels - seulement Budget et Donations
        $totalBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $currentYear);
        $totalDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $currentYear);

        return [
            'labels' => ['Budgets', 'Donations'],
            'data' => [$totalBudget, $totalDonations],
            'colors' => ['#8b5cf6', '#f59e0b'] // Violet pour budget, Orange pour donations
        ];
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
