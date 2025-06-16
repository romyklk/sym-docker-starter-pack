<?php

namespace App\Service\UserProfil;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service centralisé pour la validation d'accès et la gestion des autorisations utilisateur.
 */
class UserAccessValidator
{
    public function __construct(
        private readonly TokenStorageInterface $tokenStorage,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Récupère l'utilisateur authentifié et vérifie qu'il s'agit bien d'une instance User.
     *
     * @throws AccessDeniedException
     */
    public function getAuthenticatedUser(): User
    {
        $token = $this->tokenStorage->getToken();

        if (!$token) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_authenticated'));
        }

        $currentUser = $token->getUser();

        if (!$currentUser instanceof User) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_authenticated'));
        }

        return $currentUser;
    }

    /**
     * Vérifie que l'utilisateur connecté a le droit d'accéder aux données d'un autre utilisateur par ID.
     *
     * @throws AccessDeniedException
     */
    public function checkUserAccess(User $currentUser, int $userId, string $errorMessageKey): void
    {
        if ($userId !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans($errorMessageKey));
        }
    }

    /**
     * Vérifie que l'utilisateur connecté a le droit d'accéder aux données d'un autre utilisateur via l'entité User.
     *
     * @throws AccessDeniedException
     */
    public function checkUserEntityAccess(User $currentUser, User $targetUser, string $errorMessageKey): void
    {
        if ($targetUser->getId() !== $currentUser->getId()) {
            throw new AccessDeniedException($this->translator->trans($errorMessageKey));
        }
    }

    /**
     * Vérifie qu'un utilisateur peut modifier un profil donné.
     *
     * @throws AccessDeniedException
     */
    public function checkProfileEditAccess(User $currentUser, ?User $profileUser): void
    {
        if (null === $profileUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_found'));
        }
        $this->checkUserEntityAccess($currentUser, $profileUser, 'profil.error.unauthorized_profile_edit');
    }

    /**
     * Vérifie qu'un utilisateur peut supprimer un compte donné.
     *
     * @throws AccessDeniedException
     */
    public function checkAccountDeletionAccess(User $currentUser, ?User $accountUser): void
    {
        if (null === $accountUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_found'));
        }
        $this->checkUserEntityAccess($currentUser, $accountUser, 'profil.error.unauthorized_account_deletion');
    }

    /**
     * Vérifie qu'un utilisateur peut accéder aux réservations d'un autre utilisateur.
     *
     * @throws AccessDeniedException
     */
    public function checkMeetingsAccess(User $currentUser, ?User $targetUser): void
    {
        if (null === $targetUser) {
            throw new AccessDeniedException($this->translator->trans('profil.error.user_not_found'));
        }
        $this->checkUserEntityAccess($currentUser, $targetUser, 'profil.error.no_access_to_reservations');
    }

    /**
     * Vérifie si l'utilisateur actuel est le propriétaire d'une ressource.
     */
    public function isOwner(User $currentUser, User $resourceOwner): bool
    {
        return $currentUser->getId() === $resourceOwner->getId();
    }
}
