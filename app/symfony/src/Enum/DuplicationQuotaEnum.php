<?php

namespace App\Enum;

enum DuplicationQuotaEnum: int
{
    case BASIC = 12;
    case STANDARD = 50;
    case PREMIUM = 100;

    /**
     * Retourne tous les quotas disponibles.
     *
     * @return array<string, int>
     */
    public static function getAllQuotas(): array
    {
        return [
            'BASIC' => self::BASIC->value,
            'STANDARD' => self::STANDARD->value,
            'PREMIUM' => self::PREMIUM->value,
        ];
    }

    /**
     * Retourne le quota par défaut.
     */
    public static function getDefault(): self
    {
        return self::BASIC;
    }

    /**
     * Retourne la description du quota.
     */
    public function getDescription(): string
    {
        return match ($this) {
            self::BASIC => 'Forfait Basic - 12 duplications par mois',
            self::STANDARD => 'Forfait Standard - 50 duplications par mois',
            self::PREMIUM => 'Forfait Premium - 100 duplications par mois',
        };
    }

    /**
     * Retourne le nom du niveau.
     */
    public function getLevelName(): string
    {
        return match ($this) {
            self::BASIC => 'Basic',
            self::STANDARD => 'Standard',
            self::PREMIUM => 'Premium',
        };
    }
}
