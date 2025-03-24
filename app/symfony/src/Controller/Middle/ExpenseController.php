<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Entity\User;
use App\Form\ExpenseType;
use App\Manager\ExpenseManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/expense', name: 'app_middle_expense_')]
#[IsGranted('VIEW_ENTITE')]
final class ExpenseController extends AbstractController
{
    public function __construct(
        public ExpenseManager $expenseManager,
    ) {
    }

    #[Route('/document/{id}', name: 'document')]
    public function viewDocument(Expense $expense): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        if ($expense->getBudget()->getEntity() !== $currentUser->getEntite()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas accès à ce document');
        }

        if (!$expense->getDocument()) {
            throw $this->createNotFoundException('Ce document n\'existe pas');
        }

        $documentPath = $this->getParameter('kernel.project_dir').'/public/uploads/expense_documents/'.$expense->getDocument();

        if (!file_exists($documentPath)) {
            throw $this->createNotFoundException('Le fichier physique n\'existe pas');
        }

        $mimeType = mime_content_type($documentPath);

        $response = new BinaryFileResponse($documentPath);
        $response->headers->set('Content-Type', $mimeType);

        $fileExtension = pathinfo($expense->getDocument(), PATHINFO_EXTENSION);
        $disposition = in_array(strtolower($fileExtension), ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'avif'])
            ? ResponseHeaderBag::DISPOSITION_INLINE
            : ResponseHeaderBag::DISPOSITION_ATTACHMENT;

        $response->setContentDisposition(
            $disposition,
            $expense->getDocument()
        );

        return $response;
    }

    #[Route('/expense/{id}', name: 'expense')]
    public function expense(Expense $expense): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        if ($expense->getBudget()->getEntity() !== $currentUser->getEntite()) {
            return $this->redirectToRoute('app_middle_budget_list');
        }

        return $this->render('middle/expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }

    #[Route('/withdraw/{id}', name: 'withdraw')]
    public function withdraw(Budget $budget, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $currentBalance = $this->expenseManager->getBalance($budget);
        $totalExpense = $this->expenseManager->getTotalExpensesByBudget($budget, $currentUser->getEntite());
        $currentBalance -= $totalExpense;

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
            'currentBalance' => $this->expenseManager->getBalance($budget) - $this->expenseManager->getTotalExpensesByBudget($budget, $currentUser->getEntite()),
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
