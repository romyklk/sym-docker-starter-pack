<?php

namespace App\Manager;

use App\Entity\User;
use App\Service\Chart\ChartDataProviderInterface;
use App\Service\Dashboard\DashboardMeetingService;
use App\Service\Dashboard\DashboardTeamService;

/**
 * Manager pour le dashboard.
 */
class DashboardManager
{
    public function __construct(
        private readonly EntiteManager $entiteManager,
        private readonly ChartDataProviderInterface $chartDataProvider,
        private readonly DashboardMeetingService $dashboardMeetingService,
        private readonly DashboardTeamService $dashboardTeamService,
    ) {
    }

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

    /**
     * Récupère les prochains meetings confirmés.
     *
     * @param User $user  L'utilisateur connecté
     * @param int  $limit Le nombre maximum de meetings à récupérer
     *
     * @return array{success: bool, meetings: array<array{datetime: string, status: string, statusClass: string, type: string, typeClass: string, typeIcon: string, title: string, personName: string, location: string}>}
     */
    public function getUpcomingMeetings(User $user, int $limit = 3): array
    {
        $entite = $user->getEntite();

        return $this->dashboardMeetingService->getUpcomingConfirmedMeetings($entite, $limit);
    }

    /**
     * Récupère les membres admin de l'équipe.
     *
     * @param User $user  L'utilisateur connecté
     * @param int  $limit Le nombre maximum de membres à récupérer
     *
     * @return array{success: bool, teamMembers: array<array{name: string, role: string, avatar: string, fonction: string}>}
     */
    public function getAdminTeamMembers(User $user, int $limit = 4): array
    {
        $entite = $user->getEntite();

        return $this->dashboardTeamService->getAdminTeamMembers($entite, $limit);
    }
}
