<?php

declare(strict_types=1);

namespace App\DTO;

/**
 * Data Transfer Object for contact form data.
 */
final class ContactDTO
{
    /**
     * @param string      $firstName   First name of the contact
     * @param string      $lastName    Last name of the contact
     * @param string      $email       Email address of the contact
     * @param string|null $phone       Phone number of the contact (optional)
     * @param string      $serviceType Type of service requested
     * @param string      $message     Message content
     */
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public ?string $phone,
        public string $serviceType,
        public string $message,
    ) {
    }

    /**
     * Convert to array representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'serviceType' => $this->serviceType,
            'message' => $this->message,
        ];
    }

    /**
     * Get full name.
     */
    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }
}
