<?php

namespace App\Tests\Enum;

use App\Enum\MeetingStatusEnum;

class MeetingStatusEnumTest extends AbstractEnumTest
{
    protected function getEnumClass(): string
    {
        return MeetingStatusEnum::class;
    }

    protected function getExpectedCases(): array
    {
        return [
            'CONFIRMED' => 'confirmed',
            'PENDING' => 'pending',
            'ARCHIVED' => 'archived',
            'CANCELED' => 'canceled',
            'IN_PROGRESS' => 'in_progress',
        ];
    }
}