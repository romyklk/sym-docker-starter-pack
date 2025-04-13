<?php

namespace App\Enum;

enum MonthEnum: string
{
    case JANUARY = 'january';
    case FEBRUARY = 'february';
    case MARCH = 'march';
    case APRIL = 'april';
    case MAY = 'may';
    case JUNE = 'june';
    case JULY = 'july';
    case AUGUST = 'august';
    case SEPTEMBER = 'september';
    case OCTOBER = 'october';
    case NOVEMBER = 'november';
    case DECEMBER = 'december';

    /**
     * Renvoie tous les mois de l'année.
     *
     * @return array<MonthEnum>
     */
    public static function getMonths(): array
    {
        return [
            self::JANUARY,
            self::FEBRUARY,
            self::MARCH,
            self::APRIL,
            self::MAY,
            self::JUNE,
            self::JULY,
            self::AUGUST,
            self::SEPTEMBER,
            self::OCTOBER,
            self::NOVEMBER,
            self::DECEMBER,
        ];
    }

    /**
     * Renvoie les mois sous forme de tableau pour les graphiques.
     *
     * @return array<string>
     */
    public static function getMonthsForChart(): array
    {
        return array_map(
            fn(MonthEnum $month) => 'month.' . $month->value . '.short',
            self::getMonths()
        );
    }

    /**
     * Renvoie la clé de traduction pour le nom complet du mois.
     */
    public function getFullTranslationKey(): string
    {
        return 'month.' . $this->value . '.full';
    }

    /**
     * Renvoie la clé de traduction pour l'abréviation du mois.
     */
    public function getShortTranslationKey(): string
    {
        return 'month.' . $this->value . '.short';
    }
}
