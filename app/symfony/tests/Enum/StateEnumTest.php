<?php

namespace App\Tests\Enum;

use App\Enum\StateEnum;

class StateEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return StateEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'DEMO' => 'DEMO',
            'COMMERCIALIZED' => 'COMMERCIALIZED',
            'DISCONTINUED' => 'DISCONTINUED',
        ];
    }
}