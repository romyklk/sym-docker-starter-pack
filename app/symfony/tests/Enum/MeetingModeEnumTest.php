<?php

namespace App\Tests\Enum;

use App\Enum\MeetingModeEnum;

class MeetingModeEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return MeetingModeEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'TELEPHONE' => 'telephone',
            'PRESENTIEL' => 'presentiel',
            'VISIO' => 'visio',
        ];
    }
}