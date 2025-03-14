<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum TypeInviteEnum: string implements TranslatableInterface
{
    case TYPE_INVITE = 'type_invite';
    case TYPE_SPEAKER = 'type_speaker';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
