<?php

namespace App\Controller\Middle;

use App\Entity\Budget;
use App\Entity\User;
use App\Form\BudgetType;
use App\Manager\BudgetManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/middle/budget', name: 'app_middle_budget_')]
#[IsGranted('VIEW_ENTITE')]
final class BudgetController extends AbstractController
{
    public function __construct(public BudgetManager $budgetManager)
    {
    }

    #[Route('/', name: 'list')]
    public function index(): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        return $this->render('middle/budget/list.html.twig', [
            'budgets' => $this->budgetManager->listByEntity($currentUser->getEntite()),
        ]);
    }

    #[Route('/add', name: 'add')]
    public function add(Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $budget = new Budget();
        $budget->setEntity($currentUser->getEntite());
        $form = $this->createForm(BudgetType::class, $budget);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->budgetManager->create($budget);

            return $this->redirectToRoute('app_middle_budget_list');
        }

        return $this->render('middle/budget/add.html.twig', [
            'budget' => $budget,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'edit')]
    public function edit(Budget $budget, Request $request): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $form = $this->createForm(BudgetType::class, $budget);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->budgetManager->edit($budget);

            return $this->redirectToRoute('app_middle_budget_list');
        }

        return $this->render('middle/budget/edit.html.twig', [
            'budget' => $budget,
        ]);
    }

    #[Route('/delete/{id}', name: 'delete')]
    public function delete(Budget $budget): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser instanceof User) {
            return $this->redirectToRoute('app_middle_member_list');
        }

        $this->budgetManager->delete($budget);

        return $this->redirectToRoute('app_middle_budget_list');
    }
}
