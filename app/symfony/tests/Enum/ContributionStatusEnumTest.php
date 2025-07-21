<?php

namespace App\Tests\Enum;

use App\Enum\ContributionStatusEnum;

class ContributionStatusEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return ContributionStatusEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'ACTIVE' => 'ACTIVE',
            'CLOSED' => 'CLOSED',
        ];
    }
}
