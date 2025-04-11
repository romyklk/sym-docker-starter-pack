<?php

namespace App\Tests\Enum;

use App\Enum\TypeInviteEnum;

class TypeInviteEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return TypeInviteEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'TYPE_INVITE' => 'type_invite',
            'TYPE_SPEAKER' => 'type_speaker',
        ];
    }
}