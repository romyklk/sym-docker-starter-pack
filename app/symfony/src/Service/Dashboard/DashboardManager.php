<?php

namespace App\Service\Dashboard;

use App\Entity\Entite;
use App\Entity\User;
use App\Repository\AvailabilityRepository;
use App\Repository\WorshipRepository;
use App\Service\Chart\DashboardChartDataProvider;

/**
 * Gère la logique métier et l'accès aux données pour le tableau de bord.
 * Centralise les opérations liées au tableau de bord selon les principes SOLID.
 */
class DashboardManager
{
    public function __construct(
        private readonly DashboardChartDataProvider $chartDataProvider,
        private readonly WorshipRepository $worshipRepository,
        private readonly AvailabilityRepository $availabilityRepository,
        private readonly DashboardMeetingService $dashboardMeetingService,
    ) {
    }

    /**
     * Récupère les données des graphiques de croissance et d'analyse.
     *
     * @return array{
     *     growthChartData: array{
     *         budget: array{labels: array<string>, data: array<float>},
     *         donation: array{labels: array<string>, data: array<float>}
     *     },
     *     analyticsChartData: array{labels: array<string>, data: array<float>, colors: array<string>}
     * }
     */
    public function getDashboardChartData(User $user): array
    {
        $growthChartData = [
            'budget' => $this->chartDataProvider->getMonthlyBudgetData($user),
            'donation' => $this->chartDataProvider->getMonthlyDonationData($user),
        ];

        $analyticsChartData = $this->chartDataProvider->getAnalyticsData($user);

        return [
            'growthChartData' => $growthChartData,
            'analyticsChartData' => $analyticsChartData,
        ];
    }

    /**
     * Récupère les données des graphiques pour une année spécifique.
     *
     * @return array{
     *     success: bool,
     *     year: int,
     *     data: array{
     *         growthData: array{
     *             budget: array{labels: array<string>, data: array<float>},
     *             donation: array{labels: array<string>, data: array<float>}
     *         },
     *         analyticsData: array{labels: array<string>, data: array<float>, colors: array<string>}
     *     }
     * }
     */
    public function getYearData(User $user, int $year): array
    {
        $yearData = $this->chartDataProvider->getDataForYear($user, $year);

        return [
            'success' => true,
            'year' => $year,
            'data' => [
                'growthData' => [
                    'budget' => $yearData['budget'],
                    'donation' => $yearData['donation'],
                ],
                'analyticsData' => $yearData['analytics'],
            ],
        ];
    }

    /**
     * Récupère les prochains cultes (maximum 3).
     *
     * @return array{success: bool, worships: array<array{title: string, date: string, time: string}>}
     */
    public function getUpcomingWorships(?Entite $entite): array
    {
        $worships = [];

        if ($entite) {
            $upcomingWorships = $this->worshipRepository->findUpcomingWorships($entite, 3);

            foreach ($upcomingWorships as $worship) {
                $worships[] = [
                    'title' => $worship->getName(),
                    'date' => $worship->getStartDate()->format('Y-m-d'),
                    'time' => $worship->getStartDate()->format('H:i'),
                ];
            }
        }

        return [
            'success' => true,
            'worships' => $worships,
        ];
    }

    /**
     * Récupère les événements du calendrier pour un mois donné.
     *
     * @return array{success: bool, events: array<array{title: string, start: string, startTime: string, endTime: string|null, description: string|null, type: string}>}
     */
    public function getCalendarEvents(?Entite $entite, int $year, int $month): array
    {
        $events = [];

        if ($entite) {
            // Récupérer les cultes du mois
            $worships = $this->worshipRepository->findWorshipsForMonth($entite, $year, $month);

            foreach ($worships as $worship) {
                $events[] = [
                    'title' => $worship->getName(),
                    'start' => $worship->getStartDate()->format('Y-m-d'),
                    'startTime' => $worship->getStartDate()->format('H:i'),
                    'endTime' => $worship->getEndDate() ? $worship->getEndDate()->format('H:i') : null,
                    'description' => $worship->getDescription(),
                    'type' => 'worship',
                ];
            }

            // Récupérer les disponibilités du mois
            $availabilities = $this->availabilityRepository->findAvailabilitiesForMonth($entite, $year, $month);

            foreach ($availabilities as $availability) {
                $events[] = [
                    'title' => $availability->getName(),
                    'start' => $availability->getDateStart()->format('Y-m-d'),
                    'startTime' => $availability->getDateStart()->format('H:i'),
                    'endTime' => $availability->getDateEnd() ? $availability->getDateEnd()->format('H:i') : null,
                    'description' => $availability->getDescription(),
                    'type' => 'availability',
                ];
            }
        }

        return [
            'success' => true,
            'events' => $events,
        ];
    }

    /**
     * Récupère les prochains meetings confirmés.
     *
     * @param Entite|null $entite L'entité concernée
     * @param int         $limit  Le nombre maximum de meetings à récupérer
     *
     * @return array{success: bool, meetings: array<array{datetime: string, status: string, statusClass: string, type: string, typeClass: string, typeIcon: string, title: string, personName: string, location: string}>}
     */
    public function getUpcomingMeetings(?Entite $entite, int $limit = 3): array
    {
        return $this->dashboardMeetingService->getUpcomingConfirmedMeetings($entite, $limit);
    }
}
