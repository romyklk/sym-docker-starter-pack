<?php

namespace App\Security\Voter;

use App\Entity\Entite;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class UserEntiteVoter extends Voter
{
    public const VIEW = 'VIEW_ENTITE';
    public const EDIT = 'EDIT_ENTITE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT]) && $subject instanceof Entite;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::EDIT => $this->canEdit($user),
            self::VIEW => $this->canView($user),
            default => false,
        };

    }

    private function canEdit(User $user): bool
    {
        return $this->canView($user);
    }

    private function canView(User $user): bool
    {
        if ($user->getRoles() === 'ROLE_ADMIN' || $user->getRoles() === 'ROLE_SUPER_ADMIN' || $user->getEntite() !== null) {
            return true;
        }

        return false;
    }
}
