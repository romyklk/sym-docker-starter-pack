<?php

namespace App\Tests\Enum;

use App\Enum\RoleInviteEnum;

class RoleInviteEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return RoleInviteEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'ROLE_INVITE' => 'role_invite',
            'ROLE_SPEAKER' => 'role_speaker',
            'ROLE_LEADER' => 'role_leader',
            'ROLE_MEMBER' => 'role_member',
        ];
    }
}