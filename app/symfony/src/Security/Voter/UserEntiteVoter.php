<?php

namespace App\Security\Voter;

use App\Entity\Entite;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, User>
 */
final class UserEntiteVoter extends Voter
{
    public const VIEW = 'VIEW_ENTITE';
    public const EDIT = 'EDIT_ENTITE';

    /** @var array<string> */
    protected array $attributes = [
        self::VIEW,
        self::EDIT,
    ];

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT]);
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
        if (in_array('ROLE_ADMIN', $user->getRoles()) || in_array('ROLE_SUPER_ADMIN', $user->getRoles())) {
            return true;
        }

        if ($user->getEntite() instanceof Entite && in_array('ROLE_USER', $user->getRoles())) {
            return true;
        }

        return false;
    }
}
