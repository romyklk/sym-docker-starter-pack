<?php

namespace App\Controller\Middle;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/middle/user', name: 'app_middle_user_')]
final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        return $this->render('middle/dashboard/dasboard.html.twig');
    }


    #[Route('/add-user', name: 'add')]
    public function addUser(): Response
    {
        return $this->render('middle/dashboard/add_user.html.twig');
    }

    #[Route('/create-link', name: 'create_link')]
    public function create(): Response
    {
        return $this->render('middle/dashboard/create_link.html.twig');
    }

    #[Route('/liste-user', name: 'liste')]
    public function listeUser(): Response
    {
        return $this->render('middle/dashboard/liste_user.html.twig');
    }


    
}


