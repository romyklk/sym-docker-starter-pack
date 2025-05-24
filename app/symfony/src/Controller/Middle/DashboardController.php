<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Security\Voter\AccessVoter;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/middle/user/{_locale}', name: 'app_middle_user_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();

        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/dashboard/dasboard.html.twig');
    }
}
