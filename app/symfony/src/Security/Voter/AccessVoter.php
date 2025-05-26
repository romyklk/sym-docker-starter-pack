<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, User>
 */
final class AccessVoter extends Voter
{
    public const ACCESS_ROLE_USER = 'ACCESS_ROLE_USER';
    public const ACCESS_ROLE_MEMBER = 'ACCESS_ROLE_MEMBER';
    public const ACCESS_ROLE_LEADERSHIP = 'ACCESS_ROLE_LEADERSHIP';

    public function __construct(private readonly AuthorizationCheckerInterface $authChecker)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
            self::ACCESS_ROLE_USER,
            self::ACCESS_ROLE_MEMBER,
            self::ACCESS_ROLE_LEADERSHIP,
        ])
            && $subject instanceof User;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::ACCESS_ROLE_USER => $this->canViewUser($user),
            self::ACCESS_ROLE_MEMBER => $this->canViewMember($user),
            self::ACCESS_ROLE_LEADERSHIP => $this->canViewLeadership($user),
            default => false,
        };
    }

    public function canViewUser(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_USER', $user)
            || $this->authChecker->isGranted('ROLE_MEMBER', $user)
        ;
    }

    public function canViewMember(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_MEMBER', $user);
    }

    public function canViewLeadership(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_MANAGER', $user)
            || $this->authChecker->isGranted('ROLE_ADMIN', $user)
            || $this->authChecker->isGranted('ROLE_COLLABORATEUR', $user)
            || $this->authChecker->isGranted('ROLE_LEADERSHIP', $user)
            || $this->authChecker->isGranted('ROLE_PASTORAL', $user)
        ;
    }
}
