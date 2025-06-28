<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Manager\DashboardManager;
use App\Security\Voter\AccessVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/middle/user/{_locale}', name: 'app_middle_user_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(AccessVoter $accessVoter, DashboardManager $dashboardManager): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        // Récupération des données pour les stats cards
        $activeUsersData = $dashboardManager->getActiveUsersData($currentUser);
        $budgetData = $dashboardManager->getBudgetData($currentUser);
        $donationData = $dashboardManager->getDonationData($currentUser);
        $evolutionData = $dashboardManager->getNewMemberEvolutionData($currentUser);

        // Récupération des graphiques nécessaires
        $activeUsersChart = $dashboardManager->createActiveUsersChart($currentUser);
        $budgetChart = $dashboardManager->createBudgetChart($currentUser);
        $donationChart = $dashboardManager->createDonationChart($currentUser);
        $evolutionChart = $dashboardManager->createEvolutionChart($currentUser);

        return $this->render('middle/dashboard/dashboard.html.twig', [
            'activeUsersData' => $activeUsersData,
            'budgetData' => $budgetData,
            'donationData' => $donationData,
            'evolutionData' => $evolutionData,
            'activeUsersChart' => $activeUsersChart,
            'budgetChart' => $budgetChart,
            'donationChart' => $donationChart,
            'evolutionChart' => $evolutionChart,
        ]);
    }
}
