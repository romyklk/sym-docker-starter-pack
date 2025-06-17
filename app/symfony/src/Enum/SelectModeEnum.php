<?php

namespace App\Enum;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Énumération des modes de sélection pour la duplication.
 * 
 * Principe Type Safety : Évite les magic strings et offre une validation à la compilation.
 */
enum SelectModeEnum: string
{
    case MANUAL = 'manual';
    case RECURRENCE = 'recurrence';

    /**
     * Retourne la clé de traduction du mode.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::MANUAL => 'availability.selection_mode.manual.label',
            self::RECURRENCE => 'availability.selection_mode.recurrence.label',
        };
    }

    /**
     * Retourne le libellé traduit du mode.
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
            self::MANUAL => 'availability.selection_mode.manual.description',
            self::RECURRENCE => 'availability.selection_mode.recurrence.description',
        };
    }

    /**
     * Retourne la description traduite du mode.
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
            self::MANUAL => 'fas fa-calendar-alt',
            self::RECURRENCE => 'fas fa-sync-alt',
        };
    }

    /**
     * Crée un enum à partir d'une string, avec fallback.
     */
    public static function fromString(?string $value): self
    {
        if ($value === null) {
            return self::MANUAL; // Valeur par défaut
        }

        return self::tryFrom($value) ?? self::MANUAL;
    }

    /**
     * Retourne tous les modes sous forme de tableau pour les formulaires.
     *
     * @return array<string, string>
     */
    public static function getChoices(): array
    {
        return [
            self::MANUAL->getLabel() => self::MANUAL->value,
            self::RECURRENCE->getLabel() => self::RECURRENCE->value,
        ];
    }
}
