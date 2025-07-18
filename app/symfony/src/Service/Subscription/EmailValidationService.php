<?php

declare(strict_types=1);

namespace App\Service\Subscription;

use App\Entity\User;
use App\Repository\UserRepository;

/**
 * Service de validation d'email pour les abonnements.
 */
final readonly class EmailValidationService
{
    public function __construct(
        private UserRepository $userRepository,
    ) {
    }

    /**
     * Vérifie si un email existe déjà en base de données.
     */
    public function emailExists(string $email): bool
    {
        return $this->userRepository->emailExists($email);
    }

    /**
     * Trouve un utilisateur par son email.
     */
    public function findUserByEmail(string $email): ?User
    {
        return $this->userRepository->findOneByEmail($email);
    }

    /**
     * Valide l'email pour la création d'abonnement.
     *
     * @return array{valid: bool, user: User|null, message: string|null}
     */
    public function validateEmailForSubscription(string $email): array
    {
        $existingUser = $this->findUserByEmail($email);

        if (null === $existingUser) {
            return [
                'valid' => true,
                'user' => null,
                'message' => null,
            ];
        }

        return [
            'valid' => false,
            'user' => $existingUser,
            'message' => 'subscription.email.already_exists',
        ];
    }
}
