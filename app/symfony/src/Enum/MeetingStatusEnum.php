<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum MeetingStatusEnum: string implements TranslatableInterface
{
    case CONFIRMED = 'confirmed';
    case PENDING = 'pending';
    case ARCHIVED = 'archived';
    case CANCELED = 'canceled';
    case IN_PROGRESS = 'in_progress';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
