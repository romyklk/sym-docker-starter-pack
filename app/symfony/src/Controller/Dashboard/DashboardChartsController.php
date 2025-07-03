<?php

namespace App\Controller\Dashboard;

use App\Service\Chart\DashboardChartDataProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour la mise à jour partielle des graphiques via Turbo Frame.
 * Optimisé pour des mises à jour rapides sans rechargement complet de page.
 */
#[Route('/dashboard/charts', name: 'dashboard_charts_')]
#[IsGranted('ROLE_USER')]
class DashboardChartsController extends AbstractController
{
    public function __construct(
        private readonly DashboardChartDataProvider $chartDataProvider
    ) {}

    /**
     * Retourne uniquement la section des graphiques pour mise à jour Turbo Frame.
     * Permet de rafraîchir les données sans recharger toute la page.
     */
    #[Route('/refresh', name: 'refresh', methods: ['GET'])]
    public function refresh(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        // Récupération des données optimisées (cache + requêtes groupées)
        $growthChartData = [
            'budget' => $this->chartDataProvider->getMonthlyBudgetData($user),
            'donation' => $this->chartDataProvider->getMonthlyDonationData($user)
        ];

        $analyticsChartData = $this->chartDataProvider->getAnalyticsData($user);

        return $this->render('middle/dashboard/components/_charts.html.twig', [
            'growthChartData' => $growthChartData,
            'analyticsChartData' => $analyticsChartData
        ]);
    }
}
