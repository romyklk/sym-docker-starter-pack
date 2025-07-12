<?php

namespace App\Controller\Middle\Dashboard;

use App\Entity\User;
use App\Manager\DashboardManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/middle/user/{_locale}', name: 'app_middle_user_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(Request $request, DashboardManager $dashboardManager): Response
    {
        // Définir explicitement la locale à partir de l'URL
        $locale = $request->attributes->get('_locale', 'fr');
        $request->setLocale($locale);

        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('Vous devez être connecté pour accéder au dashboard.');
        }

        // Vérifier que l'utilisateur a bien une entité associée
        if (!$currentUser->getEntite()) {
            throw $this->createAccessDeniedException('Vous devez être associé à une entité pour accéder au dashboard.');
        }

        // Récupération des données pour les stats cards (3 cartes seulement)
        $activeUsersData = $dashboardManager->getActiveUsersWithGenderData($currentUser);
        $currentMonthBudgetData = $dashboardManager->getCurrentMonthBudgetData($currentUser);
        $currentMonthDonationData = $dashboardManager->getCurrentMonthDonationData($currentUser);

        // Récupération des données pour les graphiques
        $availableYears = $dashboardManager->getAvailableYears($currentUser);
        $defaultYear = !empty($availableYears) ? $availableYears[0] : (int) date('Y'); // Prendre la première année disponible (la plus récente)

        $growthChartData = $dashboardManager->getGrowthChartData($currentUser);
        $analyticsChartData = $dashboardManager->getAnalyticsChartData($currentUser);

        // Récupération des prochains meetings
        $upcomingMeetingsData = $dashboardManager->getUpcomingMeetings($currentUser);

        // Récupération des membres admins de l'équipe
        $adminTeamMembersData = $dashboardManager->getAdminTeamMembers($currentUser);

        return $this->render('middle/dashboard/dashboard.html.twig', [
            'activeUsersData' => $activeUsersData,
            'currentMonthBudgetData' => $currentMonthBudgetData,
            'currentMonthDonationData' => $currentMonthDonationData,
            'growthChartData' => $growthChartData,
            'analyticsChartData' => $analyticsChartData,
            'availableYears' => $availableYears,
            'currentYear' => $defaultYear,
            'upcomingMeetingsData' => $upcomingMeetingsData,
            'adminTeamMembersData' => $adminTeamMembersData,
        ]);
    }
}
