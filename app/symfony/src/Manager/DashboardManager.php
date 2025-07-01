<?php

namespace App\Manager;

use App\Entity\User;
use App\Enum\MonthEnum;
use Symfony\Contracts\Translation\TranslatorInterface as TranslatorContract;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

class DashboardManager
{
    public function __construct(
        private readonly EntiteManager $entiteManager,
        private readonly ChartBuilderInterface $chartBuilder,
        private readonly TranslatorContract $translator,
    ) {}

    /**
     * Gets the active users data with gender breakdown for the connected user's entity.
     *
     * @return array<string, string|float|int|bool>
     */
    public function getActiveUsersWithGenderData(User $user): array
    {
        $entite = $user->getEntite();

        return $this->entiteManager->getActiveUsersWithGenderData($entite);
    }

    /**
     * Gets the current month budget data for the connected user's entity.
     *
     * @return array<string, string|float|bool>
     */
    public function getCurrentMonthBudgetData(User $user): array
    {
        $entite = $user->getEntite();

        return $this->entiteManager->getCurrentMonthBudgetData($entite);
    }

    /**
     * Gets the current month donation data for the connected user's entity.
     *
     * @return array<string, string|float|bool>
     */
    public function getCurrentMonthDonationData(User $user): array
    {
        $entite = $user->getEntite();

        return $this->entiteManager->getCurrentMonthDonationData($entite);
    }

    /**
     * Gets the new member evolution data for the connected user's entity.
     *
     * @return array<string, float|bool>
     */
    public function getNewMemberEvolutionData(User $user): array
    {
        $entite = $user->getEntite();

        return $this->entiteManager->getNewMemberEvolutionData($entite);
    }

    /**
     * Récupère les abréviations de mois traduites pour les graphiques.
     *
     * @return array<string>
     */
    private function getTranslatedMonthsForCharts(): array
    {
        $months = MonthEnum::getMonthsForChart();

        return array_map(
            fn(string $monthKey) => $this->translator->trans($monthKey),
            $months
        );
    }

    /**
     * Creates a chart for budget data for the current year by month.
     */
    public function createBudgetChart(User $user): Chart
    {
        $entite = $user->getEntite();
        $currentYear = (int) date('Y');

        // Tableau des mois en français (traduits)
        $months = $this->getTranslatedMonthsForCharts();

        // Récupération des données budget par mois
        $budgetData = [];

        if ($entite) {
            // Si on a des données réelles, on peut les récupérer par mois
            // Pour l'instant, on utilise des données fictives
            $currentYearBudget = $this->entiteManager->getBudgetData($entite);
            $totalBudget = (float) $currentYearBudget['currentYearBudget'];

            // Distribution du budget par mois (répartition fictive)
            $budgetData = [
                $totalBudget * 0.05,  // Janvier
                $totalBudget * 0.07,  // Février
                $totalBudget * 0.08,  // Mars
                $totalBudget * 0.09,  // Avril
                $totalBudget * 0.10,  // Mai
                $totalBudget * 0.12,  // Juin
                $totalBudget * 0.08,  // Juillet
                $totalBudget * 0.06,  // Août
                $totalBudget * 0.10,  // Septembre
                $totalBudget * 0.11,  // Octobre
                $totalBudget * 0.09,  // Novembre
                $totalBudget * 0.05,  // Décembre
            ];
        } else {
            // Si pas d'entité, on met des zéros
            $budgetData = array_fill(0, 12, 0);
        }

        // Déterminer si le budget est en hausse ou en baisse
        $isIncrease = $entite && isset($currentYearBudget['isIncrease']) ? $currentYearBudget['isIncrease'] : false;

        // Couleur de la ligne selon l'évolution du budget
        $borderColor = $isIncrease ? 'rgb(46, 204, 113)' : 'rgb(231, 76, 60)'; // vert si positif, rouge si négatif
        $backgroundColor = $isIncrease ? 'rgba(46, 204, 113, 0.2)' : 'rgba(231, 76, 60, 0.2)';

        // Create the chart
        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);

        $chart->setData([
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Budget ' . $currentYear,
                    'backgroundColor' => $backgroundColor,
                    'borderColor' => $borderColor,
                    'data' => $budgetData,
                    'tension' => 0.4,
                    'borderWidth' => 2,
                    'pointRadius' => 0,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'display' => false,
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'display' => false,
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => false,
                ],
            ],
            'elements' => [
                'point' => [
                    'radius' => 0,
                    'hoverRadius' => 0,
                ],
                'line' => [
                    'tension' => 0.4,
                    'borderWidth' => 2,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'layout' => [
                'padding' => 0,
            ],
        ]);

        return $chart;
    }

    /**
     * Creates a chart for active users data.
     */
    public function createActiveUsersChart(User $user): Chart
    {
        $entite = $user->getEntite();

        // Tableau des mois en français (traduits)
        $months = $this->getTranslatedMonthsForCharts();

        // Récupération des données pour représenter l'évolution des utilisateurs actifs
        $activeUsersData = [];

        if ($entite) {
            $activeUsersInfo = $this->entiteManager->getActiveUsersData($entite);
            $activeUsers = $activeUsersInfo['activeUsers'];

            // Distribution non-linéaire des utilisateurs actifs sur l'année pour créer une courbe
            $activeUsersData = [
                $activeUsers * 0.70,  // Janvier
                $activeUsers * 0.75,  // Février
                $activeUsers * 0.82,  // Mars
                $activeUsers * 0.90,  // Avril
                $activeUsers * 0.86,  // Mai
                $activeUsers * 0.88,  // Juin
                $activeUsers * 0.85,  // Juillet
                $activeUsers * 0.78,  // Août
                $activeUsers * 0.92,  // Septembre
                $activeUsers * 0.95,  // Octobre
                $activeUsers * 0.91,  // Novembre
                $activeUsers * 1.00,  // Décembre
            ];
        } else {
            $activeUsersData = array_fill(0, 12, 0);
        }

        // Détermine si le ratio est bon
        $isGoodRatio = $entite && isset($activeUsersInfo['isGoodRatio']) ? $activeUsersInfo['isGoodRatio'] : false;

        // Couleur de la ligne en fonction du ratio
        $borderColor = $isGoodRatio ? 'rgb(52, 152, 219)' : 'rgb(231, 76, 60)'; // bleu si bon ratio, rouge sinon
        $backgroundColor = $isGoodRatio ? 'rgba(52, 152, 219, 0.2)' : 'rgba(231, 76, 60, 0.2)';

        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);

        $chart->setData([
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Membres Actifs',
                    'backgroundColor' => $backgroundColor,
                    'borderColor' => $borderColor,
                    'data' => $activeUsersData,
                    'tension' => 0.4,
                    'borderWidth' => 2,
                    'pointRadius' => 0,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'display' => false,
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'display' => false,
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => false,
                ],
            ],
            'elements' => [
                'point' => [
                    'radius' => 0,
                    'hoverRadius' => 0,
                ],
                'line' => [
                    'tension' => 0.4,
                    'borderWidth' => 2,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'layout' => [
                'padding' => 0,
            ],
        ]);

        return $chart;
    }

    /**
     * Creates a chart for donation data.
     */
    public function createDonationChart(User $user): Chart
    {
        $entite = $user->getEntite();
        $currentYear = (int) date('Y');

        // Tableau des mois en français (traduits)
        $months = $this->getTranslatedMonthsForCharts();

        // Récupération des données donations par mois
        $donationData = [];

        if ($entite) {
            $donationInfo = $this->entiteManager->getDonationData($entite);
            $totalDonations = (float) $donationInfo['currentYearDonations'];

            // Distribution des dons par mois (fictive)
            $donationData = [
                $totalDonations * 0.07,  // Janvier
                $totalDonations * 0.06,  // Février
                $totalDonations * 0.08,  // Mars
                $totalDonations * 0.09,  // Avril
                $totalDonations * 0.08,  // Mai
                $totalDonations * 0.07,  // Juin
                $totalDonations * 0.06,  // Juillet
                $totalDonations * 0.05,  // Août
                $totalDonations * 0.09,  // Septembre
                $totalDonations * 0.12,  // Octobre
                $totalDonations * 0.14,  // Novembre
                $totalDonations * 0.09,  // Décembre
            ];
        } else {
            $donationData = array_fill(0, 12, 0);
        }

        // Déterminer si les donations sont en hausse
        $isIncrease = $entite && isset($donationInfo['isIncrease']) ? $donationInfo['isIncrease'] : false;

        // Couleur de la ligne selon l'évolution des dons
        $borderColor = $isIncrease ? 'rgb(241, 196, 15)' : 'rgb(231, 76, 60)'; // jaune si positif, rouge si négatif
        $backgroundColor = $isIncrease ? 'rgba(241, 196, 15, 0.2)' : 'rgba(231, 76, 60, 0.2)';

        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);

        $chart->setData([
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Dons ' . $currentYear,
                    'backgroundColor' => $backgroundColor,
                    'borderColor' => $borderColor,
                    'data' => $donationData,
                    'tension' => 0.4,
                    'borderWidth' => 2,
                    'pointRadius' => 0,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'display' => false,
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'display' => false,
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => false,
                ],
            ],
            'elements' => [
                'point' => [
                    'radius' => 0,
                    'hoverRadius' => 0,
                ],
                'line' => [
                    'tension' => 0.4,
                    'borderWidth' => 2,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'layout' => [
                'padding' => 0,
            ],
        ]);

        return $chart;
    }

    /**
     * Creates a chart for member evolution data.
     */
    public function createEvolutionChart(User $user): Chart
    {
        $entite = $user->getEntite();
        $currentYear = (int) date('Y');

        // Tableau des mois en français (traduits)
        $months = $this->getTranslatedMonthsForCharts();

        // Récupération des données d'évolution par mois
        $evolutionData = [];

        if ($entite) {
            $evolutionInfo = $this->entiteManager->getNewMemberEvolutionData($entite);
            $currentYearPercentage = (float) $evolutionInfo['currentYearPercentage'];

            // Simulation de l'évolution non-linéaire sur l'année pour créer une courbe
            $evolutionData = [
                $currentYearPercentage * 0.10,  // Janvier
                $currentYearPercentage * 0.20,  // Février
                $currentYearPercentage * 0.35,  // Mars
                $currentYearPercentage * 0.45,  // Avril
                $currentYearPercentage * 0.40,  // Mai
                $currentYearPercentage * 0.55,  // Juin
                $currentYearPercentage * 0.70,  // Juillet
                $currentYearPercentage * 0.65,  // Août
                $currentYearPercentage * 0.80,  // Septembre
                $currentYearPercentage * 0.90,  // Octobre
                $currentYearPercentage * 0.85,  // Novembre
                $currentYearPercentage,          // Décembre
            ];
        } else {
            $evolutionData = array_fill(0, 12, 0);
        }

        // Déterminer si l'évolution est positive
        $isIncrease = $entite && isset($evolutionInfo['isIncrease']) ? $evolutionInfo['isIncrease'] : false;

        // Couleur de la ligne selon l'évolution (indigo si positif, violet si négatif)
        $borderColor = $isIncrease ? 'rgb(75, 0, 130)' : 'rgb(231, 76, 60)'; // indigo si positif, violet si négatif
        $backgroundColor = $isIncrease ? 'rgba(75, 0, 130, 0.2)' : 'rgba(231, 76, 60, 0.2)';

        $chart = $this->chartBuilder->createChart(Chart::TYPE_LINE);

        $chart->setData([
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Évolution ' . $currentYear,
                    'backgroundColor' => $backgroundColor,
                    'borderColor' => $borderColor,
                    'data' => $evolutionData,
                    'tension' => 0.4,
                    'borderWidth' => 2,
                    'pointRadius' => 0,
                ],
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'display' => false,
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'display' => false,
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => false,
                ],
            ],
            'elements' => [
                'point' => [
                    'radius' => 0,
                    'hoverRadius' => 0,
                ],
                'line' => [
                    'tension' => 0.4,
                    'borderWidth' => 2,
                ],
            ],
            'responsive' => true,
            'maintainAspectRatio' => false,
            'layout' => [
                'padding' => 0,
            ],
        ]);

        return $chart;
    }

    /**
     * Gets all dashboard data in one call.
     *
     * @return array<string, mixed>
     */
    public function getAllDashboardData(User $user): array
    {
        $entite = $user->getEntite();

        return [
            'budgetData' => $this->entiteManager->getBudgetData($entite),
            'donationData' => $this->entiteManager->getDonationData($entite),
            'activeUsersData' => $this->entiteManager->getActiveUsersData($entite),
            'evolutionData' => $this->entiteManager->getNewMemberEvolutionData($entite),
            'budgetChart' => $this->createBudgetChart($user),
            'activeUsersChart' => $this->createActiveUsersChart($user),
            'donationChart' => $this->createDonationChart($user),
            'evolutionChart' => $this->createEvolutionChart($user),
        ];
    }
}
