<?php

namespace App\Service\UserProfil;

use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service centralisé pour la validation des tokens CSRF.
 */
class CsrfValidationService
{
    public function __construct(
        private readonly CsrfTokenManagerInterface $csrfTokenManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Valide un token CSRF et lève une exception en cas d'échec.
     *
     * @throws AccessDeniedException Si le token CSRF est invalide
     */
    public function validateToken(string $tokenId, string $tokenValue, string $errorMessage): void
    {
        if (!$this->csrfTokenManager->isTokenValid(new \Symfony\Component\Security\Csrf\CsrfToken($tokenId, $tokenValue))) {
            throw new AccessDeniedException($this->translator->trans($errorMessage));
        }
    }

    /**
     * Génère un nouveau token CSRF pour l'ID donné.
     */
    public function generateToken(string $tokenId): string
    {
        return $this->csrfTokenManager->getToken($tokenId)->getValue();
    }

    /**
     * Valide un token CSRF et retourne un booléen.
     */
    public function isTokenValid(string $tokenId, string $tokenValue): bool
    {
        return $this->csrfTokenManager->isTokenValid(new \Symfony\Component\Security\Csrf\CsrfToken($tokenId, $tokenValue));
    }
}
