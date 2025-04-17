<?php

namespace App\Tests\Enum;

use App\Enum\MeetingTypeEnum;

class MeetingTypeEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return MeetingTypeEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'MARIAGE' => 'mariage',
            'SPIRITUEL' => 'spirituel',
            'CONFESSION' => 'confession',
            'TEMOIGNAGE' => 'temoignage',
            'DONS' => 'dons',
            'PERSONNEL' => 'personnel',
            'FAMILIALE' => 'familiale',
            'COUPLE' => 'couple',
        ];
    }
}