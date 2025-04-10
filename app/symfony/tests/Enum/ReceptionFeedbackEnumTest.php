<?php

namespace App\Tests\Enum;

use App\Enum\ReceptionFeedbackEnum;

class ReceptionFeedbackEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return ReceptionFeedbackEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'EXCELLENT' => 'excellent',
            'GOOD' => 'good',
            'AVERAGE' => 'average',
            'POOR' => 'poor',
            'VERY_POOR' => 'very_poor',
        ];
    }
}