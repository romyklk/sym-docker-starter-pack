<?php

declare(strict_types=1);

namespace App\Message;

use App\Entity\User;

final readonly class ToggleUserStatusMessage
{
    public const TEMPLATE_USER_STATUS_DISABLED = 'emails/user_status_disabled.html.twig';
    public const TEMPLATE_USER_STATUS_ENABLED = 'emails/user_status_enabled.html.twig';

    public function __construct(
        public User $user,
    ) {
    }

    public function getUser(): User
    {
        return $this->user;
    }
}
