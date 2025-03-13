<?php

declare(strict_types=1);

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatableInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

enum RoleInviteEnum: string implements TranslatableInterface
{
    case ROLE_INVITE = 'role_invite';
    case ROLE_SPEAKER = 'role_speaker';
    case ROLE_LEADER = 'role_leader';
    case ROLE_MEMBER = 'role_member';

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->name, locale: $locale);
    }
}
