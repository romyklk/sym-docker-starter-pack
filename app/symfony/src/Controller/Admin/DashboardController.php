<?php

namespace App\Controller\Admin;

use App\Entity\Admin;
use App\Entity\Availability;
use App\Entity\CategoryFonction;
use App\Entity\Contact;
use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use App\Entity\EmailOperator;
use App\Entity\Entite;
use App\Entity\Expense;
use App\Entity\Fonction;
use App\Entity\Meeting;
use App\Entity\Organization;
use App\Entity\Packaging;
use App\Entity\Payment;
use App\Entity\Subscription;
use App\Entity\TypeDonation;
use App\Entity\User;
use App\Entity\Waitlist;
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
        return $this->render('admin/dashboard.html.twig', [
            'title' => 'Church Manager Admin',
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Church Manager Admin')
            ->setFaviconPath('img/logo/32X32.png')
        ;
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('app.admin.menu.dashboard', 'fa fa-home');
        yield MenuItem::linkToRoute('app.admin.menu.audit', 'fas fa-user-secret', 'dh_auditor_list_audits');
        yield MenuItem::linkToCrud('app.admin.menu.user', 'fas fa-users', User::class);
        yield MenuItem::linkToCrud('app.admin.menu.admin', 'fas fa-web-awesome', Admin::class);
        yield MenuItem::linkToCrud('app.admin.menu.email_operator', 'fas fa-envelope', EmailOperator::class);
        yield MenuItem::linkToCrud('app.admin.menu.contact', 'fas fa-envelope', Contact::class);
        yield MenuItem::linkToCrud('app.admin.menu.payment', 'fas fa-credit-card', Payment::class);
        yield MenuItem::linkToCrud('app.admin.menu.subscription', 'fas fa-subscript', Subscription::class);
        yield MenuItem::linkToCrud('app.admin.menu.waitlist', 'fas fa-list', Waitlist::class);
        yield MenuItem::linkToCrud('app.admin.menu.availability', 'fas fa-clock', Availability::class);
        yield MenuItem::linkToCrud('app.admin.menu.meeting', 'fas fa-calendar', Meeting::class);
        yield MenuItem::linkToCrud('app.admin.menu.packaging', 'fas fa-layer-group', Packaging::class);
        yield MenuItem::linkToCrud('app.admin.menu.category_fonction', 'fas fa-list', CategoryFonction::class);
        yield MenuItem::linkToCrud('app.admin.menu.fonction', 'fas fa-heart', Fonction::class);
        yield MenuItem::linkToCrud('app.admin.menu.entite', 'fas fa-paperclip', Entite::class);
        yield MenuItem::linkToCrud('app.admin.menu.organization', 'fas fa-landmark', Organization::class);
        yield MenuItem::linkToCrud('app.admin.menu.contribution', 'fas fa-cogs', Contribution::class);
        yield MenuItem::linkToCrud('app.admin.menu.contribution_transaction', 'fas fa-cogs', ContributionTransaction::class);
        yield MenuItem::linkToCrud('app.admin.menu.expense', 'fas fa-cogs', Expense::class);
        yield MenuItem::linkToCrud('app.admin.menu.type_donation', 'fas fa-cogs', TypeDonation::class);
    }
}
