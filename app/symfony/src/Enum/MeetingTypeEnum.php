<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum MeetingTypeEnum: string implements TranslatableInterface
{
    case MARIAGE = 'mariage';
    case SPIRITUEL = 'spirituel';
    case CONFESSION = 'confession';
    case TEMOIGNAGE = 'temoignage';
    case DONS = 'dons';
    case PERSONNEL = 'personnel';
    case FAMILIALE = 'familiale';
    case COUPLE = 'couple';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans('label.type.'.$this->value, locale: $locale);
    }
}
