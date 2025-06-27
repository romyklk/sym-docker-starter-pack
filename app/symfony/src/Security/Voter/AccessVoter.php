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
    public const ACCESS_ROLE_MIDDLE = 'ACCESS_ROLE_MIDDLE';
    public const ACCESS_ROLE_MEMBER = 'ACCESS_ROLE_MEMBER';
    public const ACCESS_ROLE_LEADERSHIP = 'ACCESS_ROLE_LEADERSHIP';

    public function __construct(private readonly AuthorizationCheckerInterface $authChecker)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [
            self::ACCESS_ROLE_MIDDLE,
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
            self::ACCESS_ROLE_MIDDLE => $this->canViewMiddle($user),
            self::ACCESS_ROLE_MEMBER => $this->canViewMember($user),
            self::ACCESS_ROLE_LEADERSHIP => $this->canViewLeadership($user),
            default => false,
        };
    }

    public function canViewMiddle(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_COMMUNICATION', $user)
            || $this->authChecker->isGranted('ROLE_AUDITOR', $user)
        ;
    }

    public function canViewMember(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_MEMBER', $user)
            || $this->authChecker->isGranted('ROLE_USER', $user)
            || $this->authChecker->isGranted('ROLE_COLLABORATEUR', $user)
            || $this->authChecker->isGranted('ROLE_MANAGER', $user)
            || $this->authChecker->isGranted('ROLE_ADMIN_FINANCE', $user)
            || $this->authChecker->isGranted('ROLE_LOUANGE_ADORATION', $user)
            || $this->authChecker->isGranted('ROLE_PROTOCOLE', $user)
            || $this->authChecker->isGranted('ROLE_INTEGRATION', $user)
            || $this->authChecker->isGranted('ROLE_MULTIMEDIA', $user)
            || $this->authChecker->isGranted('ROLE_ENTRETIEN', $user)
            || $this->authChecker->isGranted('ROLE_SANTE', $user)
            || $this->authChecker->isGranted('ROLE_FEMMES', $user)
            || $this->authChecker->isGranted('ROLE_HOMMES', $user)
            || $this->authChecker->isGranted('ROLE_EVANGELISATION', $user)
            || $this->authChecker->isGranted('ROLE_JEUNESSE', $user)
            || $this->authChecker->isGranted('ROLE_EDUCATION_CHRETIENNE', $user)
            || $this->authChecker->isGranted('ROLE_INTERCESSION', $user)
            || $this->authChecker->isGranted('ROLE_ARTS_CULTURE', $user)
            || $this->authChecker->isGranted('ROLE_SECURITE', $user)
            || $this->authChecker->isGranted('ROLE_JURIDIQUE', $user)
            || $this->authChecker->isGranted('ROLE_RESPONSABLE', $user)
            || $this->authChecker->isGranted('ROLE_TRADUCTION', $user)
            || $this->authChecker->isGranted('ROLE_ENFANTS', $user)
            || $this->authChecker->isGranted('ROLE_INFORMATIQUE', $user)
            || $this->authChecker->isGranted('ROLE_SENIORS', $user)
        ;
    }

    public function canViewLeadership(User $user): bool
    {
        return $this->authChecker->isGranted('ROLE_ADMIN', $user)
            || $this->authChecker->isGranted('ROLE_LEADERSHIP', $user)
            || $this->authChecker->isGranted('ROLE_PASTORAL', $user)
        ;
    }
}
