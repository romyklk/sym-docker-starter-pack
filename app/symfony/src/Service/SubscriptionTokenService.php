<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Subscription;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Service simple pour gérer les tokens d'accès aux pages de confirmation.
 * Utilise la session pour stocker temporairement les tokens.
 */
final class SubscriptionTokenService
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * Génère un token unique pour la page de succès.
     */
    public function generateSuccessToken(Subscription $subscription): string
    {
        $token = $this->generateToken();

        $session = $this->requestStack->getSession();
        // Stocker dans la session avec expiration
        $session->set('subscription_token_'.$token, [
            'subscription_id' => $subscription->getId(),
            'user_id' => $subscription->getUser()?->getId(),
            'type' => 'success',
            'created_at' => time(),
            'expires_at' => time() + 3600, // 1 heure
        ]);

        return $token;
    }

    /**
     * Génère un token unique pour la page d'annulation.
     */
    public function generateCancelToken(string $userEmail): string
    {
        $token = $this->generateToken();

        $session = $this->requestStack->getSession();
        $session->set('subscription_token_'.$token, [
            'user_email' => $userEmail,
            'type' => 'cancel',
            'created_at' => time(),
            'expires_at' => time() + 3600,
        ]);

        return $token;
    }

    /**
     * Valide et consomme un token de succès (usage unique).
     *
     * @return array{subscription_id: int, user_id: int|null, type: string, created_at: int, expires_at: int}|null
     */
    public function validateAndConsumeSuccessToken(string $token): ?array
    {
        $session = $this->requestStack->getSession();
        $key = 'subscription_token_'.$token;
        $data = $session->get($key);

        if (!$data || !is_array($data)) {
            return null;
        }

        // Vérifier l'expiration
        if (time() > $data['expires_at']) {
            $session->remove($key);

            return null;
        }

        // Vérifier le type
        if ('success' !== $data['type']) {
            return null;
        }

        // Consommer le token (usage unique)
        $session->remove($key);

        return $data;
    }

    /**
     * Valide et consomme un token d'annulation (usage unique).
     *
     * @return array{user_email: string, type: string, created_at: int, expires_at: int}|null
     */
    public function validateAndConsumeCancelToken(string $token): ?array
    {
        $session = $this->requestStack->getSession();
        $key = 'subscription_token_'.$token;
        $data = $session->get($key);

        if (!$data || !is_array($data)) {
            return null;
        }

        // Vérifier l'expiration
        if (time() > $data['expires_at']) {
            $session->remove($key);

            return null;
        }

        // Vérifier le type
        if ('cancel' !== $data['type']) {
            return null;
        }

        // Consommer le token (usage unique)
        $session->remove($key);

        return $data;
    }

    /**
     * Génère un token cryptographiquement sûr.
     */
    private function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }
}
