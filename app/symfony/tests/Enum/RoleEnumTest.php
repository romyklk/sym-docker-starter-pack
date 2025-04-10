<?php

namespace App\Tests\Enum;

use App\Enum\RoleEnum;

class RoleEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return RoleEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'ROLE_USER' => 'ROLE_USER',
            'ROLE_ADMIN' => 'ROLE_ADMIN',
            'ROLE_AUDITOR' => 'ROLE_AUDITOR',
            'ROLE_SUPER_ADMIN' => 'ROLE_SUPER_ADMIN',
        ];
    }
}