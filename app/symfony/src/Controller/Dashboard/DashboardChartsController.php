<?php

namespace App\Controller\Dashboard;

use App\Entity\User;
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
        private readonly DashboardChartDataProvider $chartDataProvider,
    ) {
    }

    /**
     * Retourne uniquement la section des graphiques pour mise à jour Turbo Frame.
     * Permet de rafraîchir les données sans recharger toute la page.
     */
    #[Route('/refresh', name: 'refresh', methods: ['GET'])]
    public function refresh(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User not found');
        }

        // Récupération des données optimisées (cache + requêtes groupées)
        $growthChartData = [
            'budget' => $this->chartDataProvider->getMonthlyBudgetData($user),
            'donation' => $this->chartDataProvider->getMonthlyDonationData($user),
        ];

        $analyticsChartData = $this->chartDataProvider->getAnalyticsData($user);

        return $this->render('middle/dashboard/components/_charts.html.twig', [
            'growthChartData' => $growthChartData,
            'analyticsChartData' => $analyticsChartData,
        ]);
    }

    /**
     * Récupère les données des graphiques pour une année spécifique via AJAX.
     */
    #[Route('/year/{year}', name: 'get_year_data', methods: ['GET'])]
    public function getYearData(int $year): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User not found');
        }

        // Validation de l'année (pas plus de 10 ans dans le passé, pas dans le futur)
        $currentYear = (int) date('Y');
        if ($year < ($currentYear - 10) || $year > $currentYear) {
            throw $this->createNotFoundException('Invalid year');
        }

        // Récupération des données pour l'année demandée
        $yearData = $this->chartDataProvider->getDataForYear($user, $year);

        return $this->json([
            'success' => true,
            'year' => $year,
            'data' => [
                'growthData' => [
                    'budget' => $yearData['budget'],
                    'donation' => $yearData['donation'],
                ],
                'analyticsData' => $yearData['analytics'],
            ],
        ]);
    }
}
