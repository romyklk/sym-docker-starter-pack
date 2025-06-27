<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Entity\User;
use App\Form\ExpenseType;
use App\Manager\ExpenseManager;
use App\Security\Voter\AccessVoter;
use App\Security\Voter\UserBudgetVoter;
use App\Service\DocumentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

#[Route('/middle/expense', name: 'app_middle_expense_')]
#[IsGranted('VIEW_ENTITE')]
#[IsGranted(UserBudgetVoter::IS_AUTHENTICATED_USER)]
final class ExpenseController extends AbstractController
{
    public function __construct(
        public ExpenseManager $expenseManager,
        private DocumentService $documentService,
        private TranslatorInterface $translator,
    ) {
    }

    #[Route('/document/{id}', name: 'document')]
    public function viewDocument(Expense $expense, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $this->denyAccessUnlessGranted(UserBudgetVoter::ACCESS_DOCUMENT, $expense, $this->translator->trans('app.expense.error.document_access_denied'));

        return $this->documentService->getDocumentResponse($expense->getDocument());
    }

    #[Route('/expense/{id}', name: 'expense')]
    #[IsGranted(UserBudgetVoter::ACCESS_EXPENSE, 'expense')]
    public function expense(Expense $expense, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException('app_middle_user_dashboard');
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        return $this->render('middle/expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }

    #[Route('/withdraw/{id}', name: 'withdraw')]
    #[IsGranted(UserBudgetVoter::ACCESS_BUDGET, 'budget')]
    public function withdraw(Budget $budget, Request $request, AccessVoter $accessVoter): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException($this->translator->trans('app.expense.error.unauthorized_user'));
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        $currentBalance = $this->expenseManager->getBalance($budget);
        $totalExpense = $this->expenseManager->getTotalExpensesByBudget($budget, $currentUser->getEntite());
        $currentBalance -= $totalExpense;

        if ($currentBalance <= 0) {
            $this->addFlash('danger', $this->translator->trans('app.expense.error.no_funds'));

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $budget->getId()]);
        }

        $expense = new Expense();
        $expense->setBudget($budget);

        $expense->setCreatedBy($currentUser);

        $form = $this->createForm(ExpenseType::class, $expense, [
            'max_amount' => $currentBalance,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->expenseManager->withdraw($budget, $expense);
            $token = $this->generateConfirmationToken($expense->getId(), $request);

            return $this->redirectToRoute('app_middle_expense_confirm_transaction', [
                'id' => $expense->getId(),
                'token' => $token,
            ]);
        }

        return $this->render('middle/expense/withdraw.html.twig', [
            'form' => $form,
            'budget' => $budget,
            'currentBalance' => $currentBalance,
        ]);
    }

    #[Route('/confirmation/{id}/{token}', name: 'confirm_transaction')]
    #[IsGranted(UserBudgetVoter::ACCESS_EXPENSE, 'expense')]
    public function confirmTransaction(Expense $expense, string $token, Request $request, AccessVoter $accessVoter): Response
    {
        $session = $request->getSession();
        $sessionKey = 'expense_confirmation_'.$expense->getId();
        $sessionData = $session->get($sessionKey);

        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            throw $this->createAccessDeniedException($this->translator->trans('app.expense.error.unauthorized_user'));
        }

        if (!$accessVoter->canViewLeadership($currentUser)) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce contenu.');
        }

        if (!$sessionData || !is_array($sessionData)) {
            $this->addFlash('warning', $this->translator->trans('app.expense.confirm.page_expired'));

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $expense->getBudget()->getId()]);
        }

        $storedToken = $sessionData['token'];
        $expiresAt = $sessionData['expires_at'];

        if ($expiresAt < time() || $storedToken !== $token) {
            $this->addFlash('warning', $this->translator->trans('app.expense.confirm.token_invalid'));
            $session->remove($sessionKey);

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $expense->getBudget()->getId()]);
        }

        $session->remove($sessionKey);

        return $this->render('middle/expense/confirmation.html.twig', [
            'expense' => $expense,
            'budget' => $expense->getBudget(),
            'currentBalance' => $this->expenseManager->getBalance($expense->getBudget()) - $this->expenseManager->getTotalExpensesByBudget($expense->getBudget(), $currentUser->getEntite()),
        ]);
    }

    private function generateConfirmationToken(int $expenseId, Request $request): string
    {
        $token = bin2hex(random_bytes(16));
        $sessionKey = 'expense_confirmation_'.$expenseId;
        $sessionData = [
            'token' => $token,
            'expires_at' => time() + 300,
        ];
        $request->getSession()->set($sessionKey, $sessionData);

        return $token;
    }
}
