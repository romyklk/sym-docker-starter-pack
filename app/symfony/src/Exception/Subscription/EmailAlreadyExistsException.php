<?php

declare(strict_types=1);

namespace App\Exception\Subscription;

use App\Entity\User;

/**
 * Exception levée quand un email existe déjà lors de la création d'un abonnement.
 */
final class EmailAlreadyExistsException extends \Exception
{
    public function __construct(
        private readonly User $existingUser,
        string $message = 'subscription.email_already_exists',
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getExistingUser(): User
    {
        return $this->existingUser;
    }
}
