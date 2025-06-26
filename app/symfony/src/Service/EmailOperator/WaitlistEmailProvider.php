<?php

namespace App\Service\EmailOperator;

use App\Entity\Waitlist;

final class WaitlistEmailProvider implements EmailVariableProviderInterface
{
    public function __construct(private readonly Waitlist $waitlist)
    {
    }

    /**
     * @return array<string, string>
     */
    public function getReplacements(): array
    {
        return [
            '[email]' => $this->waitlist->getEmail(),
        ];
    }

    public function getEmail(): string
    {
        return $this->waitlist->getEmail();
    }
}
