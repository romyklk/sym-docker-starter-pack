<?php

namespace App\Tests\Enum;

use App\Enum\GenderEnum;

class GenderEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return GenderEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'MAN' => 'MAN',
            'WOMAN' => 'WOMAN',
        ];
    }
}