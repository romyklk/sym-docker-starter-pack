<?php

namespace App\Manager;

use App\Entity\Entite;
use App\Repository\EntiteRepository;

class EntiteManager
{
    public function __construct(
        private readonly EntiteRepository $entiteRepository,
    ) {
    }

    /**
     * Récupère les données de budget pour une entité
     * et calcule le pourcentage d'évolution par rapport à l'année précédente.
     *
     * @return array<string, string|float|bool>
     */
    public function getBudgetData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'currentYearBudget' => 0.00,
                'previousYearBudget' => 0.00,
                'percentageChange' => 0.00,
                'isIncrease' => false,
            ];
        }

        $currentYear = (int) date('Y');
        $previousYear = $currentYear - 1;

        $currentYearBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $currentYear);
        $previousYearBudget = $this->entiteRepository->calculateTotalBudgetForYear($entite, $previousYear);

        $percentageChange = $this->calculatePercentageChange($currentYearBudget, $previousYearBudget);
        $isIncrease = $currentYearBudget >= $previousYearBudget;

        return [
            'currentYearBudget' => $currentYearBudget,
            'previousYearBudget' => $previousYearBudget,
            'percentageChange' => abs($percentageChange),
            'isIncrease' => $isIncrease,
        ];
    }

    /**
     * Récupère les données de dons pour une entité
     * et calcule le pourcentage d'évolution par rapport à l'année précédente.
     *
     * @return array<string, string|float|bool>
     */
    public function getDonationData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'currentYearDonations' => 0.00,
                'previousYearDonations' => 0.00,
                'percentageChange' => 0.00,
                'isIncrease' => false,
            ];
        }

        $currentYear = (int) date('Y');
        $previousYear = $currentYear - 1;

        $currentYearDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $currentYear);
        $previousYearDonations = $this->entiteRepository->calculateTotalDonationsForYear($entite, $previousYear);

        $percentageChange = $this->calculatePercentageChange($currentYearDonations, $previousYearDonations);
        $isIncrease = $currentYearDonations >= $previousYearDonations;

        return [
            'currentYearDonations' => $currentYearDonations,
            'previousYearDonations' => $previousYearDonations,
            'percentageChange' => abs($percentageChange),
            'isIncrease' => $isIncrease,
        ];
    }

    /**
     * Récupère les données des utilisateurs actifs/inactifs pour une entité.
     *
     * @return array<string, int|float|bool>
     */
    public function getActiveUsersData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'activeUsers' => 0,
                'inactiveUsers' => 0,
                'totalUsers' => 0,
                'activePercentage' => 0.00,
                'isGoodRatio' => false,
            ];
        }

        $activeUsers = $this->entiteRepository->countActiveUsersByEntity($entite);
        $inactiveUsers = $this->entiteRepository->countInactiveUsersByEntity($entite);
        $totalUsers = $activeUsers + $inactiveUsers;

        // Calcul du pourcentage de membres actifs
        $activePercentage = $totalUsers > 0 ? ($activeUsers / $totalUsers) * 100 : 0;

        // On considère que c'est un bon ratio si plus de 70% des membres sont actifs
        $isGoodRatio = $activePercentage >= 70;

        return [
            'activeUsers' => $activeUsers,
            'inactiveUsers' => $inactiveUsers,
            'totalUsers' => $totalUsers,
            'activePercentage' => (float) $activePercentage,
            'isGoodRatio' => $isGoodRatio,
        ];
    }

    /**
     * Récupère les données d'évolution des nouveaux membres entre l'année en cours et l'année précédente.
     *
     * @return array<string, float|bool>
     */
    public function getNewMemberEvolutionData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'currentYearPercentage' => 0.00,
                'previousYearPercentage' => 0.00,
                'isIncrease' => false,
            ];
        }

        $currentYear = (int) date('Y');
        $previousYear = $currentYear - 1;

        $currentYearPercentage = $this->entiteRepository->calculateNewMembersPercentageByYear($entite, $currentYear);
        $previousYearPercentage = $this->entiteRepository->calculateNewMembersPercentageByYear($entite, $previousYear);

        $isIncrease = $currentYearPercentage >= $previousYearPercentage;

        return [
            'currentYearPercentage' => (float) $currentYearPercentage,
            'previousYearPercentage' => (float) $previousYearPercentage,
            'isIncrease' => $isIncrease,
        ];
    }

    /**
     * Calcule le pourcentage de changement entre deux valeurs.
     */
    private function calculatePercentageChange(float $current, float $previous): float
    {
        return match (true) {
            0 == $previous && $current > 0 => 100.00,
            0 == $previous => 0.00,
            default => (($current - $previous) / $previous) * 100,
        };
    }

    /**
     * Récupère les données des membres actifs avec répartition par genre pour le mois en cours.
     *
     * @return array<string, int|float|bool>
     */
    public function getActiveUsersWithGenderData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'totalActiveUsers' => 0,
                'menCount' => 0,
                'womenCount' => 0,
                'activePercentage' => 0.00,
                'isGoodRatio' => false,
            ];
        }

        $activeUsers = $this->entiteRepository->countActiveUsersByEntity($entite);
        $totalUsers = $this->entiteRepository->countTotalUsersByEntity($entite);
        $menCount = $this->entiteRepository->countActiveUsersByEntityAndGender($entite, 'MAN');
        $womenCount = $this->entiteRepository->countActiveUsersByEntityAndGender($entite, 'WOMAN');

        // Calcul du pourcentage de membres actifs
        $activePercentage = $totalUsers > 0 ? ($activeUsers / $totalUsers) * 100 : 0;

        // On considère que c'est un bon ratio si plus de 70% des membres sont actifs
        $isGoodRatio = $activePercentage >= 70;

        return [
            'totalActiveUsers' => $activeUsers,
            'menCount' => $menCount,
            'womenCount' => $womenCount,
            'activePercentage' => (float) $activePercentage,
            'isGoodRatio' => $isGoodRatio,
        ];
    }

    /**
     * Récupère le budget total pour le mois en cours.
     *
     * @return array<string, float|bool>
     */
    public function getCurrentMonthBudgetData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'currentMonthBudget' => 0.00,
                'previousMonthBudget' => 0.00,
                'percentageChange' => 0.00,
                'isIncrease' => false,
            ];
        }

        $currentMonth = (int) date('n');
        $currentYear = (int) date('Y');
        $previousMonth = 1 === $currentMonth ? 12 : $currentMonth - 1;
        $previousYear = 1 === $currentMonth ? $currentYear - 1 : $currentYear;

        $currentMonthBudget = $this->entiteRepository->calculateTotalBudgetForMonth($entite, $currentYear, $currentMonth);
        $previousMonthBudget = $this->entiteRepository->calculateTotalBudgetForMonth($entite, $previousYear, $previousMonth);

        $percentageChange = $this->calculatePercentageChange($currentMonthBudget, $previousMonthBudget);
        $isIncrease = $currentMonthBudget >= $previousMonthBudget;

        return [
            'currentMonthBudget' => $currentMonthBudget,
            'previousMonthBudget' => $previousMonthBudget,
            'percentageChange' => abs($percentageChange),
            'isIncrease' => $isIncrease,
        ];
    }

    /**
     * Récupère le total des dons pour le mois en cours.
     *
     * @return array<string, float|bool>
     */
    public function getCurrentMonthDonationData(?Entite $entite): array
    {
        if (!$entite) {
            return [
                'currentMonthDonations' => 0.00,
                'previousMonthDonations' => 0.00,
                'percentageChange' => 0.00,
                'isIncrease' => false,
            ];
        }

        $currentMonth = (int) date('n');
        $currentYear = (int) date('Y');
        $previousMonth = 1 === $currentMonth ? 12 : $currentMonth - 1;
        $previousYear = 1 === $currentMonth ? $currentYear - 1 : $currentYear;

        $currentMonthDonations = $this->entiteRepository->calculateTotalDonationsForMonth($entite, $currentYear, $currentMonth);
        $previousMonthDonations = $this->entiteRepository->calculateTotalDonationsForMonth($entite, $previousYear, $previousMonth);

        $percentageChange = $this->calculatePercentageChange($currentMonthDonations, $previousMonthDonations);
        $isIncrease = $currentMonthDonations >= $previousMonthDonations;

        return [
            'currentMonthDonations' => $currentMonthDonations,
            'previousMonthDonations' => $previousMonthDonations,
            'percentageChange' => abs($percentageChange),
            'isIncrease' => $isIncrease,
        ];
    }
}
