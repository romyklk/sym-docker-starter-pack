<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\User;

final readonly class SendWelcomeEmailMessage
{
    public const string TEMPLATE_WELCOME_EMAIL = 'emails/create_member_account.html.twig';

    public function __construct(
        public User $user,
        public string $plainPassword,
    ) {
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getPlainPassword(): string
    {
        return $this->plainPassword;
    }
}
