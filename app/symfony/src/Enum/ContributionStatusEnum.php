<?php

namespace App\Enum;

enum ContributionStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
    case CLOSED = 'CLOSED';

    public function getLabel(): string
    {
        return match ($this) {
            self::ACTIVE => 'En cours',
            self::CLOSED => 'Clôturé',
        };
    }

    public function getBadgeClass(): string
    {
        return match ($this) {
            self::ACTIVE => 'badge bg-success',
            self::CLOSED => 'badge bg-secondary',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function getChoices(): array
    {
        return [
            'En cours' => self::ACTIVE->value,
            'Clôturé' => self::CLOSED->value,
        ];
    }
}
