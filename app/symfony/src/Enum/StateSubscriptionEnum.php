<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum StateSubscriptionEnum: string implements TranslatableInterface
{
    case ACTIVE = 'ACTIVE';
    case CANCELLED = 'CANCELLED';
    case EXPIRED = 'EXPIRED';
    case PENDING = 'PENDING';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
