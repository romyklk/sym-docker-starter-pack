<?php

namespace App\Tests\Enum;

use App\Enum\StateSubscriptionEnum;

class StateSubscriptionEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return StateSubscriptionEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'ACTIVE' => 'ACTIVE',
            'CANCELLED' => 'CANCELLED',
            'EXPIRED' => 'EXPIRED',
            'PENDING' => 'PENDING',
        ];
    }
}