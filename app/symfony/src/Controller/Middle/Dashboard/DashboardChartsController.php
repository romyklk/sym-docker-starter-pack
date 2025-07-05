<?php

namespace App\Controller\Middle\Dashboard;

use App\Service\Chart\DashboardChartDataProvider;
use App\Repository\WorshipRepository;
use App\Repository\AvailabilityRepository;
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
        private readonly WorshipRepository $worshipRepository,
        private readonly AvailabilityRepository $availabilityRepository,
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

        if (!$user) {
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

    /**
     * Récupère les prochains cultes
     */
    #[Route('/upcoming-worships', name: 'upcoming_worships', methods: ['GET'])]
    public function getUpcomingWorships(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        $worships = [];
        $entite = $user->getEntite();

        if ($entite) {
            $upcomingWorships = $this->worshipRepository->createQueryBuilder('w')
                ->where('w.entity = :entite')
                ->andWhere('w.startDate >= :now')
                ->setParameter('entite', $entite)
                ->setParameter('now', new \DateTime())
                ->orderBy('w.startDate', 'ASC')
                ->setMaxResults(3)
                ->getQuery()
                ->getResult();

            foreach ($upcomingWorships as $worship) {
                $worships[] = [
                    'title' => $worship->getName(),
                    'date' => $worship->getStartDate()->format('Y-m-d'),
                    'time' => $worship->getStartDate()->format('H:i')
                ];
            }
        }

        return $this->json([
            'success' => true,
            'worships' => $worships,
        ]);
    }

    /**
     * Récupère les événements du calendrier pour un mois donné
     */
    #[Route('/calendar/{year}/{month}', name: 'calendar_events', methods: ['GET'])]
    public function getCalendarEvents(int $year, int $month): Response
    {
        $user = $this->getUser();

        if (!$user) {
            throw $this->createAccessDeniedException('User not found');
        }

        $events = [];
        $entite = $user->getEntite();

        if ($entite) {
            $startDate = new \DateTime("$year-$month-01");
            $endDate = clone $startDate;
            $endDate->modify('last day of this month');

            // Récupérer les cultes du mois
            $worships = $this->worshipRepository->createQueryBuilder('w')
                ->where('w.entity = :entite')
                ->andWhere('w.startDate >= :startDate')
                ->andWhere('w.startDate <= :endDate')
                ->setParameter('entite', $entite)
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate)
                ->getQuery()
                ->getResult();

            foreach ($worships as $worship) {
                $events[] = [
                    'title' => $worship->getName(),
                    'start' => $worship->getStartDate()->format('Y-m-d'),
                    'startTime' => $worship->getStartDate()->format('H:i'),
                    'endTime' => $worship->getEndDate() ? $worship->getEndDate()->format('H:i') : null,
                    'description' => $worship->getDescription(),
                    'type' => 'worship'
                ];
            }

            // Récupérer les disponibilités du mois
            $availabilities = $this->availabilityRepository->createQueryBuilder('a')
                ->where('a.entite = :entite')
                ->andWhere('a.dateStart >= :startDate')
                ->andWhere('a.dateStart <= :endDate')
                ->setParameter('entite', $entite)
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate)
                ->getQuery()
                ->getResult();

            foreach ($availabilities as $availability) {
                $events[] = [
                    'title' => $availability->getName(),
                    'start' => $availability->getDateStart()->format('Y-m-d'),
                    'startTime' => $availability->getDateStart()->format('H:i'),
                    'endTime' => $availability->getDateEnd() ? $availability->getDateEnd()->format('H:i') : null,
                    'description' => $availability->getDescription(),
                    'type' => 'availability'
                ];
            }
        }

        return $this->json([
            'success' => true,
            'events' => $events,
        ]);
    }
}
