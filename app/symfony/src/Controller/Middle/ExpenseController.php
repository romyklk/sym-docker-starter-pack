<?php

namespace App\Controller\Middle;

use App\Entity\User;
use App\Entity\Budget;
use App\Entity\Expense;
use App\Form\ExpenseType;
use App\Form\ExpenseAddType;
use App\Manager\ExpenseManager;
use App\Form\ExpenseWithdrawType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/middle/expense', name: 'app_middle_expense_')]
#[IsGranted('VIEW_ENTITE')]
final class ExpenseController extends AbstractController
{
    public function __construct(
        public ExpenseManager $expenseManager,
    ) {
    }

    /*     #[Route('/list/{id}/expense', name: 'list')]
        public function list(Budget $budget, Request $request): Response
        {
            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_middle_member_list');
            }

            $expenses = $this->expenseManager->getByBudget($budget);

            return $this->render('middle/expense/list.html.twig', [
                'expenses' => $expenses,
                'budget' => $budget,
            ]);
        } */

    /*     #[Route('/add/{id}/expense', name: 'add')]
        public function add(Budget $budget, Request $request): Response
        {
            $currentUser = $this->getUser();
            if (!$currentUser instanceof User) {
                return $this->redirectToRoute('app_middle_member_list');
            }

            $expense = new Expense();
            $expense->setBudget($budget);
            $expense->setCreatedBy($currentUser);

            $form = $this->createForm(ExpenseAddType::class, $expense);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                try {
                    $this->expenseManager->create($expense);
                    $token = $this->generateConfirmationToken($expense->getId(), $request);

                    return $this->redirectToRoute('app_middle_expense_confirm_transaction', [
                        'id' => $expense->getId(),
                        'token' => $token,
                    ]);
                } catch (\Exception $e) {
                    $form->addError(new FormError('Une erreur est survenue lors de la création du dépôt. Veuillez réessayer.'));
                }
            }

            return $this->render('middle/expense/add.html.twig', [
                'form' => $form,
                'budget' => $budget,
            ]);
        } */

    #[Route('/document/{id}', name: 'document')]
    public function viewDocument(Expense $expense): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($expense->getBudget()->getEntity() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce document');
        }

        if (!$expense->getDocument()) {
            throw $this->createNotFoundException('Ce document n\'existe pas');
        }

        return $this->redirectToRoute('app_middle_expense_list', ['id' => $expense->getBudget()->getId()]);
    }

    #[Route('/withdraw/{id}', name: 'withdraw')]
    public function withdraw(Budget $budget, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $currentBalance = $this->expenseManager->getBalance($budget);

        if ($currentBalance <= 0) {
            $this->addFlash('danger', 'Ce budget n\'a pas de fonds disponibles pour un retrait.');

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
            try {
                $this->expenseManager->withdraw($budget, $expense);

                $token = $this->generateConfirmationToken($expense->getId(), $request);

                return $this->redirectToRoute('app_middle_expense_confirm_transaction', [
                    'id' => $expense->getId(),
                    'token' => $token,
                ]);
            } catch (\Exception $e) {
                $form->addError(new FormError('Une erreur est survenue lors du retrait. Veuillez réessayer.'));
            }
        }

        return $this->render('middle/expense/withdraw.html.twig', [
            'form' => $form,
            'budget' => $budget,
            'currentBalance' => $currentBalance,
        ]);
    }

    #[Route('/confirmation/{id}/{token}', name: 'confirm_transaction')]
    public function confirmTransaction(Expense $expense, string $token, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($expense->getBudget()->getEntity() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à cette transaction');
        }
        $session = $request->getSession();
        $sessionKey = 'expense_confirmation_'.$expense->getId();
        $sessionData = $session->get($sessionKey);

        if (!$sessionData || !is_array($sessionData)) {
            $this->addFlash('warning', 'Cette page de confirmation n\'est plus accessible ou a déjà été consultée.');

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $expense->getBudget()->getId()]);
        }

        $storedToken = $sessionData['token'];
        $expiresAt = $sessionData['expires_at'];

        if ($expiresAt < time() || $storedToken !== $token) {
            $this->addFlash('warning', 'Cette page de confirmation a expiré ou n\'est plus valide.');
            $session->remove($sessionKey);

            return $this->redirectToRoute('app_middle_budget_details', ['id' => $expense->getBudget()->getId()]);
        }

        $session->remove($sessionKey);

        $budget = $expense->getBudget();

        return $this->render('middle/expense/confirmation.html.twig', [
            'expense' => $expense,
            'budget' => $budget,
            'isDeposit' => $expense->getAmount() > 0,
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
