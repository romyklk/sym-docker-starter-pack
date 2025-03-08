<?php

namespace App\Message;

use App\Entity\Budget;

final class BudgetMessage
{
    public const TEMPLATE_BUDGET_ADD = 'emails/budget.html.twig';

    private Budget $budget;

    public function __construct(Budget $budget)
    {
        $this->budget = $budget;
    }

    public function getBudget(): Budget
    {
        return $this->budget;
    }
}
