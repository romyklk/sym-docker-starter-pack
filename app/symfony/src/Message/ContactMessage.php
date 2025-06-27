<?php

namespace App\Message;

final class ContactMessage
{
    public const TEMPLATE_CONTACT_ADMIN = 'emails/contact_admin.html.twig';
    public const TEMPLATE_CONTACT_CONFIRMATION = 'emails/contact_confirmation.html.twig';

    public function __construct(
        private readonly string $firstName,
        private readonly string $lastName,
        private readonly string $email,
        private readonly ?string $number,
        private readonly string $serviceType,
        private readonly string $message,
    ) {
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function getServiceType(): string
    {
        return $this->serviceType;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
