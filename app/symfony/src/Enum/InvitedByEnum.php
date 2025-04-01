<?php

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum InvitedByEnum: string implements TranslatableInterface
{
    case SOCIAL_MEDIA = 'social_media';
    case CAME_BY_MYSELF = 'came_by_myself';
    case INVITED_BY_CHURCH_MEMBER = 'invited_by_church_member';
    case REFERRED_BY_EXTERNAL_PERSON = 'referred_by_external_person';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
