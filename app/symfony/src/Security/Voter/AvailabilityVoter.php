<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, User>
 */
class AvailabilityVoter extends Voter
{
    public const AVAILABILITY_ADMIN_VIEW = 'AVAILABILITY_ADMIN_VIEW';

    /** @var array<string> */
    protected array $attributes = [
        self::AVAILABILITY_ADMIN_VIEW,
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
            self::AVAILABILITY_ADMIN_VIEW => $this->showByAdmin(),
            default => false,
        };
    }

    public function showByAdmin(): bool
    {
        return $this->authChecker->isGranted('ROLE_ADMIN') or $this->authChecker->isGranted('ROLE_LEADERSHIP');
    }
}
