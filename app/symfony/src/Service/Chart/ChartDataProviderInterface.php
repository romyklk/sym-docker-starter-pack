<?php

namespace App\Service\Chart;

use App\Entity\User;

/**
 * Interface pour les fournisseurs de données de graphiques.
 * Respecte le principe de ségrégation d'interfaces (ISP).
 */
interface ChartDataProviderInterface
{
    /**
     * Récupère les données des budgets mensuels pour l'année courante.
     *
     * @return array{labels: array<string>, data: array<float>}
     */
    public function getMonthlyBudgetData(User $user): array;

    /**
     * Récupère les données des donations mensuelles pour l'année courante.
     *
     * @return array{labels: array<string>, data: array<float>}
     */
    public function getMonthlyDonationData(User $user): array;

    /**
     * Récupère les données des statistiques (analytics).
     *
     * @return array{labels: array<string>, data: array<float>, colors: array<string>}
     */
    public function getAnalyticsData(User $user): array;

    /**
     * Récupère les années disponibles dans la base de données pour une entité.
     *
     * @return array<int> Liste des années disponibles triées par ordre décroissant
     */
    public function getAvailableYears(User $user): array;

    /**
     * Récupère les données des graphiques pour une année spécifique.
     *
     * @return array{budget: array{labels: array<string>, data: array<float>}, donation: array{labels: array<string>, data: array<float>}, analytics: array{labels: array<string>, data: array<float>, colors: array<string>}}
     */
    public function getDataForYear(User $user, int $year): array;
}
