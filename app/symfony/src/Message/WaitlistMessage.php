<?php

namespace App\Message;

final class WaitlistMessage
{
    public const TEMPLATE_WAITLIST_ADMIN = 'emails/waitlist_admin.html.twig';
    public const TEMPLATE_WAITLIST_CONFIRMATION = 'emails/waitlist_confirmation.html.twig';

    private string $email;

    public function __construct(
        string $email,
    ) {
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
