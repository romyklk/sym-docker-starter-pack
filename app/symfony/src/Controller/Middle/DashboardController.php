<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Manager\DashboardManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/entite', name: 'app_middle_entite_')]
#[IsGranted('VIEW_ENTITE')]
final class DashboardController extends AbstractController
{
    public function __construct(
        private readonly DashboardManager $dashboardManager,
    ) {
    }

    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User || !$user->getEntite()) {
            return $this->redirectToRoute('app_middle_user_profil_account');
        }

        $dashboardData = $this->dashboardManager->getAllDashboardData($user);

        return $this->render('middle/dashboard/dashboard.html.twig', $dashboardData);
    }
}
