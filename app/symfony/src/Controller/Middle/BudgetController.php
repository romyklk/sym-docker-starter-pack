<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\User;
use App\Form\BudgetType;
use App\Manager\BudgetManager;
use App\Service\PdfGeneratorService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/budget', name: 'app_middle_budget_')]
#[IsGranted('VIEW_ENTITE')]
final class BudgetController extends AbstractController
{
    public function __construct(
        public BudgetManager $budgetManager,
        private PdfGeneratorService $pdfGeneratorService,
        private readonly PaginatorInterface $paginator,
    ) {
    }

    #[Route('/', name: 'list', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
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

    #[Route('/add', name: 'add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        try {
            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Vous devez être connecté pour effectuer cette action.',
                ], Response::HTTP_UNAUTHORIZED);
            }

            $budget = new Budget();
            $budget->setEntity($currentUser->getEntite());
            $budget->setCreatedBy($currentUser);

            $form = $this->createForm(BudgetType::class, $budget);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $this->budgetManager->create($budget);

                return $this->json([
                    'status' => 'success',
                    'message' => 'budget.flashMessage.create',
                ], Response::HTTP_OK);
            }

            $errors = [];
            foreach ($form->getErrors(true) as $error) {
                $errors[$error->getOrigin()->getName()] = $error->getMessage();
            }

            return $this->json([
                'status' => 'validation_error',
                'errors' => $errors,
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Une erreur est survenue',
            ], Response::HTTP_OK);
        }
    }

    #[Route('/edit/{id}', name: 'edit')]
    public function edit(Budget $budget, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($budget->getEntity() !== $currentUser->getEntite()) {
            return $this->redirectToRoute('app_middle_budget_list');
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
    public function downloadExpensePdf(Budget $budget): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($budget->getEntity() !== $currentUser->getEntite()) {
            return $this->redirectToRoute('app_middle_budget_list');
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
    public function toggleFavorite(
        #[MapEntity] Budget $budget,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }
        if ($budget->getCreatedBy() !== $currentUser) {
            return $this->redirectToRoute('app_middle_budget_list');
        }

        $this->budgetManager->toggleFavorite($budget);

        return $this->redirectToRoute('app_middle_budget_list');
    }

    #[Route('/details/{id}', name: 'details', methods: ['GET'])]
    public function details(
        #[MapEntity] Budget $budget,
        Request $request,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($budget->getEntity() !== $currentUser->getEntite()) {
            return $this->redirectToRoute('app_middle_budget_list');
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
    public function description(
        #[MapEntity] Budget $budget,
    ): Response {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/budget/description.html.twig', [
            'budget' => $budget,
        ]);
    }
}
