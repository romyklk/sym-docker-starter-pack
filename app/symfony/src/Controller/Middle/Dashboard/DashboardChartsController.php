<?php

namespace App\Controller\Middle\Dashboard;

use App\Entity\User;
use App\Service\Dashboard\DashboardManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Contrôleur pour la mise à jour partielle des graphiques.
 */
#[Route('/dashboard/charts', name: 'dashboard_charts_')]
#[IsGranted('ROLE_USER')]
class DashboardChartsController extends AbstractController
{
    public function __construct(
        private readonly DashboardManager $dashboardManager,
    ) {
    }

    #[Route('/refresh', name: 'refresh', methods: ['GET'])]
    public function refresh(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User type invalid');
        }

        $chartData = $this->dashboardManager->getDashboardChartData($user);

        return $this->render('middle/dashboard/components/_charts.html.twig', [
            'growthChartData' => $chartData['growthChartData'],
            'analyticsChartData' => $chartData['analyticsChartData'],
        ]);
    }

    #[Route('/year/{year}', name: 'get_year_data', methods: ['GET'])]
    public function getYearData(int $year): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User type invalid');
        }

        $currentYear = (int) date('Y');
        if ($year < ($currentYear - 10) || $year > $currentYear) {
            throw $this->createNotFoundException('Invalid year');
        }

        $yearDataResponse = $this->dashboardManager->getYearData($user, $year);

        return $this->json($yearDataResponse);
    }

    #[Route('/upcoming-worships', name: 'upcoming_worships', methods: ['GET'])]
    public function getUpcomingWorships(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User type invalid');
        }

        $upcomingWorshipsResponse = $this->dashboardManager->getUpcomingWorships($user->getEntite());

        return $this->json($upcomingWorshipsResponse);
    }

    /**
     * Récupère les événements du calendrier pour un mois spécifique.
     *
     * @param int $year  Année du calendrier
     * @param int $month Mois du calendrier
     */
    #[Route('/calendar/{year}/{month}', name: 'calendar_events', methods: ['GET'])]
    public function getCalendarEvents(int $year, int $month): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('User type invalid');
        }

        $calendarEventsResponse = $this->dashboardManager->getCalendarEvents($user->getEntite(), $year, $month);

        return $this->json($calendarEventsResponse);
    }
}
