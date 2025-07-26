<?php

namespace App\Controller\Admin;

use App\Entity\Admin;
use App\Entity\Availability;
use App\Entity\Category;
use App\Entity\CategoryFonction;
use App\Entity\Contact;
use App\Entity\Contribution;
use App\Entity\ContributionTransaction;
use App\Entity\EmailOperator;
use App\Entity\Entite;
use App\Entity\Expense;
use App\Entity\Fonction;
use App\Entity\Invite;
use App\Entity\Like;
use App\Entity\Meeting;
use App\Entity\Organization;
use App\Entity\Packaging;
use App\Entity\Payment;
use App\Entity\Post;
use App\Entity\Subscription;
use App\Entity\Tag;
use App\Entity\TypeDonation;
use App\Entity\User;
use App\Entity\Viewer;
use App\Entity\Waitlist;
use App\Entity\Worship;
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

        // --- Section AUDIT & UTILISATEURS ---
        yield MenuItem::section('Sécurité & Utilisateurs');
        yield MenuItem::linkToRoute('app.admin.menu.audit', 'fas fa-user-secret', 'dh_auditor_list_audits');
        yield MenuItem::linkToCrud('app.admin.menu.user', 'fas fa-users', User::class);
        yield MenuItem::linkToCrud('app.admin.menu.admin', 'fas fa-user-shield', Admin::class);
        yield MenuItem::linkToCrud('app.admin.menu.email_operator', 'fas fa-envelope', EmailOperator::class);
        yield MenuItem::linkToCrud('app.admin.menu.contact', 'fas fa-address-book', Contact::class);

        // --- Section FINANCES / ABONNEMENTS ---
        yield MenuItem::section('Finances & Abonnements');
        yield MenuItem::linkToCrud('app.admin.menu.payment', 'fas fa-credit-card', Payment::class);
        yield MenuItem::linkToCrud('app.admin.menu.subscription', 'fas fa-receipt', Subscription::class);
        yield MenuItem::linkToCrud('app.admin.menu.waitlist', 'fas fa-list', Waitlist::class);

        // --- Section RENDEZ-VOUS / DISPONIBILITÉS ---
        yield MenuItem::section('Planning & Disponibilités');
        yield MenuItem::linkToCrud('app.admin.menu.availability', 'fas fa-clock', Availability::class);
        yield MenuItem::linkToCrud('app.admin.menu.meeting', 'fas fa-calendar', Meeting::class);

        // --- Section STRUCTURE ORGANISATIONNELLE ---
        yield MenuItem::section('Structure & Organisation');
        yield MenuItem::linkToCrud('app.admin.menu.organization', 'fas fa-landmark', Organization::class);
        yield MenuItem::linkToCrud('app.admin.menu.entite', 'fas fa-paperclip', Entite::class);
        yield MenuItem::linkToCrud('app.admin.menu.category_fonction', 'fas fa-folder-tree', CategoryFonction::class);
        yield MenuItem::linkToCrud('app.admin.menu.fonction', 'fas fa-heart', Fonction::class);
        yield MenuItem::linkToCrud('app.admin.menu.worship', 'fas fa-church', Worship::class);
        yield MenuItem::linkToCrud('app.admin.menu.invite', 'fas fa-user-friends', Invite::class);

        // --- Section CONTRIBUTIONS / DONS / DÉPENSES ---
        yield MenuItem::section('Finances internes');
        yield MenuItem::linkToCrud('app.admin.menu.contribution', 'fas fa-donate', Contribution::class);
        yield MenuItem::linkToCrud('app.admin.menu.contribution_transaction', 'fas fa-exchange-alt', ContributionTransaction::class);
        yield MenuItem::linkToCrud('app.admin.menu.expense', 'fas fa-money-bill', Expense::class);
        yield MenuItem::linkToCrud('app.admin.menu.type_donation', 'fas fa-hand-holding-heart', TypeDonation::class);

        // --- Section OFFRES / PACKS ---
        yield MenuItem::section('Offres & Packs');
        yield MenuItem::linkToCrud('app.admin.menu.packaging', 'fas fa-box-open', Packaging::class);

        // --- Section CONTENU ---
        yield MenuItem::section('Gestion de contenu');
        yield MenuItem::linkToCrud('Catégories', 'fas fa-folder', Category::class);
        yield MenuItem::linkToCrud('Posts', 'fas fa-newspaper', Post::class);
        yield MenuItem::linkToCrud('Tags', 'fas fa-tags', Tag::class);
        yield MenuItem::linkToCrud('Likes', 'fas fa-thumbs-up', Like::class);
        yield MenuItem::linkToCrud('Viewers', 'fas fa-eye', Viewer::class);
    }
}
