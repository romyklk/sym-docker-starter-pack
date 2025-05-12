<?php

namespace App\Message;

final class ContactMessage
{
    public const TEMPLATE_CONTACT_ADMIN = 'emails/contact_admin.html.twig';
    public const TEMPLATE_CONTACT_CONFIRMATION = 'emails/contact_confirmation.html.twig';

    private string $firstName;
    private string $lastName;
    private string $email;
    private ?string $phone;
    private string $serviceType;
    private string $message;

    public function __construct(
        string $firstName,
        string $lastName,
        string $email,
        ?string $phone,
        string $serviceType,
        string $message,
    ) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->phone = $phone;
        $this->serviceType = $serviceType;
        $this->message = $message;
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

    public function getPhone(): ?string
    {
        return $this->phone;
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
