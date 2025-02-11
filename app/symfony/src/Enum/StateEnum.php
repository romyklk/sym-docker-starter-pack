<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum StateEnum: string implements TranslatableInterface
{
    case DEMO = 'DEMO';
    case COMMERCIALIZED = 'COMMERCIALIZED';
    case DISCONTINUED = 'DISCONTINUED';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
