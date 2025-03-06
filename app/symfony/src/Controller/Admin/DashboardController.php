<?php

namespace App\Controller\Admin;

use App\Entity\Admin;
use App\Entity\CategoryFonction;
use App\Entity\Entite;
use App\Entity\Fonction;
use App\Entity\Organization;
use App\Entity\Packaging;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route(path: '/admin_ze34xev/dashboard', name: 'app_admin_dashboard')]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', []);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Symfony');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('app.amin.menu.user', 'fas fa-list', User::class);
        yield MenuItem::linkToCrud('app.amin.menu.admin', 'fas fa-list', Admin::class);
        yield MenuItem::linkToCrud('app.amin.menu.packaging', 'fas fa-list', Packaging::class);
        yield MenuItem::linkToCrud('app.amin.menu.category_fonction', 'fas fa-list', CategoryFonction::class);
        yield MenuItem::linkToCrud('app.amin.menu.fonction', 'fas fa-list', Fonction::class);
        yield MenuItem::linkToCrud('app.amin.menu.entite', 'fas fa-list', Entite::class);
        yield MenuItem::linkToCrud('app.amin.menu.organization', 'fas fa-list', Organization::class);
    }
}
