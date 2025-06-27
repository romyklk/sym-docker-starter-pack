<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum MeetingModeEnum: string implements TranslatableInterface
{
    case TELEPHONE = 'telephone';
    case PRESENTIEL = 'presentiel';
    case VISIO = 'visio';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('label.mode.'.$this->value, locale: $locale);
    }
}
