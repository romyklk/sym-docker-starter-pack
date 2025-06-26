<?php

namespace App\Service\EmailOperator;

use App\Entity\Contact;

class ContactEmailProvider implements EmailVariableProviderInterface
{
    public function __construct(private readonly Contact $contact)
    {
    }

    /**
     * @return array<string, string>
     */
    public function getReplacements(): array
    {
        return [
            '[firstName]' => $this->contact->getFirstName(),
            '[lastName]' => $this->contact->getLastName(),
            '[email]' => $this->contact->getEmail(),
            '[number]' => $this->contact->getNumber() ?? '',
            '[message]' => $this->contact->getMessage() ?? '',
        ];
    }

    public function getEmail(): string
    {
        return $this->contact->getEmail();
    }
}
