<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, User>
 */
class UserVoter extends Voter
{
    public const USER_VIEW = 'USER_VIEW';
    public const USER_MEMBER = 'USER_MEMBER';

    /** @var array<string> */
    protected array $attributes = [
        self::USER_VIEW,
        self::USER_MEMBER,
    ];

    public function __construct(private readonly AuthorizationCheckerInterface $authChecker)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, $this->attributes, true)
            && ($subject instanceof User || null === $subject);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::USER_VIEW => $this->canView(),
            self::USER_MEMBER => $this->showMember(),
            default => false,
        };
    }

    public function canView(): bool
    {
        return $this->authChecker->isGranted('ROLE_USER');
    }

    public function showMember(): bool
    {
        return $this->authChecker->isGranted('ROLE_ADMIN') or $this->authChecker->isGranted('ROLE_LEADERSHIP');
    }
}
