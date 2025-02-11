<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Contracts\Translation\TranslatorInterface;

class TranslatorService
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    public function translate(string $key): string
    {
        return $this->translator->trans($key);
    }
}
