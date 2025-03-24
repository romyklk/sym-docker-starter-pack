<?php

namespace App\Security\Voter;

use App\Entity\Budget;
use App\Entity\Expense;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Budget|Expense|null>
 */
class UserBudgetVoter extends Voter
{
    public const ACCESS_EXPENSE = 'ACCESS_EXPENSE';
    public const ACCESS_BUDGET = 'ACCESS_BUDGET';
    public const ACCESS_DOCUMENT = 'ACCESS_DOCUMENT';
    public const IS_AUTHENTICATED_USER = 'IS_AUTHENTICATED_USER';

    protected function supports(string $attribute, mixed $subject): bool
    {
        if (self::IS_AUTHENTICATED_USER === $attribute) {
            return true;
        }

        if (!in_array($attribute, [
            self::ACCESS_EXPENSE,
            self::ACCESS_BUDGET,
            self::ACCESS_DOCUMENT,
        ])) {
            return false;
        }

        if ((self::ACCESS_EXPENSE === $attribute || self::ACCESS_DOCUMENT === $attribute) && !$subject instanceof Expense) {
            return false;
        }

        if (self::ACCESS_BUDGET === $attribute && !$subject instanceof Budget) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (self::IS_AUTHENTICATED_USER === $attribute) {
            return $user instanceof User && null !== $user->getEntite();
        }

        if (!$user instanceof User) {
            return false;
        }

        if (null === $user->getEntite()) {
            return false;
        }

        switch ($attribute) {
            case self::ACCESS_EXPENSE:
                return $this->canAccessExpense($subject, $user);

            case self::ACCESS_BUDGET:
                return $this->canAccessBudget($subject, $user);

            case self::ACCESS_DOCUMENT:
                return $this->canAccessExpense($subject, $user) && null !== $subject->getDocument();
        }

        return false;
    }

    private function canAccessExpense(Expense $expense, User $user): bool
    {
        if (null === $expense->getBudget()) {
            return false;
        }

        return $expense->getBudget()->getEntity() === $user->getEntite();
    }

    private function canAccessBudget(Budget $budget, User $user): bool
    {
        return $budget->getEntity() === $user->getEntite();
    }
}
