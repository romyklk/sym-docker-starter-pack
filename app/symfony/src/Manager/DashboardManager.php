<?php

namespace App\Manager;

use App\Entity\User;
use App\Service\Chart\ChartDataProviderInterface;

/**
 * Manager pour le dashboard.
 * Respecte le principe de responsabilité unique (SRP) et le principe d'inversion de dépendance (DIP).
 */
class DashboardManager
{
    public function __construct(
        private readonly EntiteManager $entiteManager,
        private readonly ChartDataProviderInterface $chartDataProvider,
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
     * Récupère les données pour le graphique de croissance (budgets et donations).
     *
     * @return array{budget: array{labels: array<string>, data: array<float>}, donation: array{labels: array<string>, data: array<float>}}
     */
    public function getGrowthChartData(User $user): array
    {
        return [
            'budget' => $this->chartDataProvider->getMonthlyBudgetData($user),
            'donation' => $this->chartDataProvider->getMonthlyDonationData($user),
        ];
    }

    /**
     * Récupère les données pour le graphique d'analytics.
     *
     * @return array{labels: array<string>, data: array<float>, colors: array<string>}
     */
    public function getAnalyticsChartData(User $user): array
    {
        return $this->chartDataProvider->getAnalyticsData($user);
    }

    /**
     * Récupère les années disponibles pour les graphiques.
     *
     * @return array<int>
     */
    public function getAvailableYears(User $user): array
    {
        return $this->chartDataProvider->getAvailableYears($user);
    }
}
