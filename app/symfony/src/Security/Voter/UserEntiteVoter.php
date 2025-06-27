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
    private const ACCESS_ROLES = [
        'ROLE_USER',
        'ROLE_MEMBER',
        'ROLE_COLLABORATEUR',
        'ROLE_MANAGER',
        'ROLE_ADMIN_FINANCE',
        'ROLE_LOUANGE_ADORATION',
        'ROLE_PROTOCOLE',
        'ROLE_INTEGRATION',
        'ROLE_MULTIMEDIA',
        'ROLE_ENTRETIEN',
        'ROLE_SANTE',
        'ROLE_AIDE_SOCIALE',
        'ROLE_FEMMES',
        'ROLE_HOMMES',
        'ROLE_EVANGELISATION',
        'ROLE_JEUNESSE',
        'ROLE_EDUCATION_CHRETIENNE',
        'ROLE_INTERCESSION',
        'ROLE_ARTS_CULTURE',
        'ROLE_SECURITE',
        'ROLE_COMMUNICATION',
        'ROLE_JURIDIQUE',
        'ROLE_RESPONSABLE',
        'ROLE_TRADUCTION',
        'ROLE_ENFANTS',
        'ROLE_INFORMATIQUE',
        'ROLE_SENIORS',
        'ROLE_PASTORAL',
        'ROLE_LEADERSHIP',
        'ROLE_MEMBRE',
    ];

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
        $roles = $user->getRoles();

        if (in_array('ROLE_ADMIN', $roles) || in_array('ROLE_SUPER_ADMIN', $roles)) {
            return true;
        }

        if ($user->getEntite() instanceof Entite) {
            $matchingRoles = array_intersect($roles, self::ACCESS_ROLES);

            return !empty($matchingRoles);
        }

        return false;
    }
}
