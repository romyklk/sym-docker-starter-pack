<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\User;
use App\Form\BudgetType;
use App\Manager\BudgetManager;
use App\Security\Voter\AccessVoter;
use App\Security\Voter\UserBudgetVoter;
use App\Service\PdfGeneratorService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/budget/{_locale}', name: 'app_middle_budget_', requirements: ['_locale' => 'fr|en'], defaults: ['_locale' => 'fr'])]
#[IsGranted('VIEW_ENTITE')]
#[IsGranted(UserBudgetVoter::IS_AUTHENTICATED_USER)]
final class BudgetController extends AbstractController
{
    public function __construct(
        public BudgetManager $budgetManager,
        private PdfGeneratorService $pdfGeneratorService,
        private readonly PaginatorInterface $paginator,
    ) {
    }

    private function getAccessLevel(AccessVoter $accessVoter): string
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('Utilisateur invalide.');
        }

        return match (true) {
            $accessVoter->canViewMember($currentUser) => 'member',
            $accessVoter->canViewMiddle($currentUser) => 'middle',
            $accessVoter->canViewLeadership($currentUser) => 'leadership',
            default => '',
        };
    }

    #[Route('/', name: 'list', methods: ['GET'])]
    public function index(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('Utilisateur invalide.');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $budget = new Budget();
        $budget->setEntity($currentUser->getEntite());
        $budget->setCreatedBy($currentUser);
        $form = $this->createForm(BudgetType::class, $budget);

        $favoritBudgets = $this->budgetManager->listFavoriteByEntity($currentUser->getEntite());
        $noFavoritBudgets = $this->budgetManager->listNotFavoriteByEntity($currentUser->getEntite());

        $favoritBudgetsData = [];
        foreach ($favoritBudgets as $budget) {
            $budgetSummary = $this->budgetManager->getBudgetWithTransactionSummary($budget, $currentUser->getEntite());
            $favoritBudgetsData[] = $budgetSummary;
        }

        $noFavoritBudgetsData = [];
        foreach ($noFavoritBudgets as $budget) {
            $budgetSummary = $this->budgetManager->getBudgetWithTransactionSummary($budget, $currentUser->getEntite());
            $noFavoritBudgetsData[] = $budgetSummary;
        }

        $paginatedNoFavoritBudgetsData = $this->paginator->paginate(
            $noFavoritBudgetsData,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('middle/budget/list.html.twig', [
            'budgets' => $paginatedNoFavoritBudgetsData,
            'favoritBudgets' => $favoritBudgetsData,
            'form' => $form,
        ]);
    }

    #[Route('/add', name: 'add', methods: ['GET', 'POST'])]
    public function add(Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $budget = new Budget();
        $budget->setEntity($currentUser->getEntite());
        $budget->setCreatedBy($currentUser);

        $form = $this->createForm(BudgetType::class, $budget, [
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'budget_form',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->budgetManager->create($budget);

            return $this->redirectToRoute('app_middle_budget_list');
        }

        return $this->render('middle/budget/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/edit/{id}', name: 'edit')]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function edit(Budget $budget, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $form = $this->createForm(BudgetType::class, $budget);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->budgetManager->edit($budget);

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $budget->getId()]);
        }

        return $this->render('middle/budget/edit.html.twig', [
            'budget' => $budget,
            'form' => $form,
        ]);
    }

    #[Route('/pdf/{id}', name: 'pdf')]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function downloadExpensePdf(Budget $budget, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $pdf = $this->pdfGeneratorService->generatePdf(
            strtoupper($budget->getName()),
            'middle/budget/pdf.html.twig',
            ['budget' => $budget]
        );

        return new Response($pdf, Response::HTTP_OK, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    #[Route('/toggle-favorite/{id}', name: 'toggle_favorite', methods: ['POST'])]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function toggleFavorite(Budget $budget, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        if ($budget->getCreatedBy() !== $currentUser) {
            return $this->redirectToRoute('app_middle_budget_list');
        }

        $this->budgetManager->toggleFavorite($budget);

        return $this->redirectToRoute('app_middle_budget_list');
    }

    #[Route('/details/{id}', name: 'details', methods: ['GET'])]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function details(Budget $budget, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $sortedTransactions = $budget->getExpenses()->toArray();
        usort($sortedTransactions, function ($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt();
        });

        $sortedPagination = $this->paginator->paginate(
            $sortedTransactions,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('middle/budget/show.html.twig', [
            'budget' => $budget,
            'summary' => $this->budgetManager->getBudgetWithTransactionSummary($budget, $currentUser->getEntite()),
            'sortedPagination' => $sortedPagination,
            'sortedTransactions' => $sortedTransactions,
        ]);
    }

    #[Route('/details/{id}/description', name: 'description', methods: ['GET'])]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function description(Budget $budget, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ('' === $this->getAccessLevel($accessVoter)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/budget/description.html.twig', [
            'budget' => $budget,
        ]);
    }
}
