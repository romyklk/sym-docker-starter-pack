<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Entity\User;
use App\Form\ExpenseType;
use App\Manager\ExpenseManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/expense', name: 'app_middle_expense_')]
#[IsGranted('VIEW_ENTITE')]
final class ExpenseController extends AbstractController
{
    public function __construct(public ExpenseManager $expenseManager)
    {
    }

    #[Route('/list/{id}/expense', name: 'list')]
    public function list(Budget $budget, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $expense = new Expense();
        $expense->setBudget($budget);
        $expense->setCreatedBy($currentUser);
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->expenseManager->create($expense);

            return $this->redirectToRoute('app_middle_expense_list', ['id' => $budget->getId()]);
        }

        return $this->render('middle/expense/index.html.twig', [
            'expenses' => $this->expenseManager->getByBudget($budget),
            'budget' => $budget,
            'form' => $form,
        ]);
    }

    #[Route('/add/{id}/expense', name: 'add')]
    public function add(Budget $budget, Request $request): Response
    {
        $expense = new Expense();
        $expense->setBudget($budget);
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->expenseManager->create($expense);

            return $this->redirectToRoute('app_middle_expense_list', ['id' => $budget->getId()]);
        }

        return $this->render('middle/expense/add.html.twig');
    }

    #[Route('/edit/{id}', name: 'edit')]
    public function edit(Expense $expense, Request $request): Response
    {
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->expenseManager->edit($expense);

            return $this->redirectToRoute('app_middle_expense_list', ['id' => $expense->getBudget()->getId()]);
        }

        return $this->render('middle/expense/edit.html.twig');
    }

    #[Route('/delete/{id}', name: 'delete')]
    public function delete(Expense $expense): Response
    {
        $this->expenseManager->delete($expense);

        return $this->redirectToRoute('app_middle_expense_list', ['id' => $expense->getBudget()->getId()]);
    }
}
