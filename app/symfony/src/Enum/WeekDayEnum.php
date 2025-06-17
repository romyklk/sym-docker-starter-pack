<?php

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Enum pour les jours de la semaine.
 * 
 * Principe type safety : Évite les magic numbers et garantit des valeurs valides.
 */
enum WeekDayEnum: int
{
    case SUNDAY = 0;
    case MONDAY = 1;
    case TUESDAY = 2;
    case WEDNESDAY = 3;
    case THURSDAY = 4;
    case FRIDAY = 5;
    case SATURDAY = 6;

    /**
     * Retourne la clé de traduction du jour.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::SUNDAY => 'availability.weekday.sunday',
            self::MONDAY => 'availability.weekday.monday',
            self::TUESDAY => 'availability.weekday.tuesday',
            self::WEDNESDAY => 'availability.weekday.wednesday',
            self::THURSDAY => 'availability.weekday.thursday',
            self::FRIDAY => 'availability.weekday.friday',
            self::SATURDAY => 'availability.weekday.saturday',
        };
    }

    /**
     * Retourne le libellé traduit du jour.
     */
    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->getLabel(), [], 'availability', $locale);
    }

    /**
     * Retourne le libellé court (3 lettres).
     */
    public function getShortLabel(): string
    {
        return match ($this) {
            self::SUNDAY => 'Dim',
            self::MONDAY => 'Lun',
            self::TUESDAY => 'Mar',
            self::WEDNESDAY => 'Mer',
            self::THURSDAY => 'Jeu',
            self::FRIDAY => 'Ven',
            self::SATURDAY => 'Sam',
        };
    }

    /**
     * Retourne tous les jours sous forme de tableau pour les formulaires.
     *
     * @return array<string, int>
     */
    public static function getChoices(): array
    {
        return [
            self::MONDAY->getLabel() => self::MONDAY->value,
            self::TUESDAY->getLabel() => self::TUESDAY->value,
            self::WEDNESDAY->getLabel() => self::WEDNESDAY->value,
            self::THURSDAY->getLabel() => self::THURSDAY->value,
            self::FRIDAY->getLabel() => self::FRIDAY->value,
            self::SATURDAY->getLabel() => self::SATURDAY->value,
            self::SUNDAY->getLabel() => self::SUNDAY->value,
        ];
    }

    /**
     * Crée un enum à partir d'un entier.
     */
    public static function fromInt(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }

    /**
     * Vérifie si c'est un jour de week-end.
     */
    public function isWeekend(): bool
    {
        return $this === self::SATURDAY || $this === self::SUNDAY;
    }

    /**
     * Vérifie si c'est un jour de semaine.
     */
    public function isWeekday(): bool
    {
        return !$this->isWeekend();
    }
}
