<?php

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Enum pour les types de récurrence.
 * 
 * Principe type safety : Évite les magic strings pour les types de récurrence.
 */
enum RecurrenceTypeEnum: string
{
    case WEEKLY = 'weekly';
    case BIWEEKLY = 'biweekly';
    case MONTHLY = 'monthly';

    /**
     * Retourne la clé de traduction du type de récurrence.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::WEEKLY => 'availability.recurrence_type.weekly.label',
            self::BIWEEKLY => 'availability.recurrence_type.biweekly.label',
            self::MONTHLY => 'availability.recurrence_type.monthly.label',
        };
    }

    /**
     * Retourne le libellé traduit du type de récurrence.
     */
    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->getLabel(), [], 'availability', $locale);
    }

    /**
     * Retourne la clé de traduction de la description.
     */
    public function getDescription(): string
    {
        return match ($this) {
            self::WEEKLY => 'availability.recurrence_type.weekly.description',
            self::BIWEEKLY => 'availability.recurrence_type.biweekly.description',
            self::MONTHLY => 'availability.recurrence_type.monthly.description',
        };
    }

    /**
     * Retourne la description traduite du type de récurrence.
     */
    public function transDescription(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->getDescription(), [], 'availability', $locale);
    }

    /**
     * Retourne l'icône Font Awesome associée.
     */
    public function getIcon(): string
    {
        return match ($this) {
            self::WEEKLY => 'fas fa-calendar-week',
            self::BIWEEKLY => 'fas fa-calendar-day',
            self::MONTHLY => 'fas fa-calendar-alt',
        };
    }

    /**
     * Retourne tous les types sous forme de tableau pour les formulaires.
     *
     * @return array<string, string>
     */
    public static function getChoices(): array
    {
        return [
            self::WEEKLY->getLabel() => self::WEEKLY->value,
            self::BIWEEKLY->getLabel() => self::BIWEEKLY->value,
            self::MONTHLY->getLabel() => self::MONTHLY->value,
        ];
    }

    /**
     * Crée un enum à partir d'une string, avec validation.
     */
    public static function fromString(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}
