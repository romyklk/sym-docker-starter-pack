<?php

namespace App\Service\Availability;

use DateTimeImmutable;
use InvalidArgumentException;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service responsable de la validation des dates pour la duplication d'availabilities.
 * 
 * Respecte le principe SRP (Single Responsibility Principle) en se concentrant
 * uniquement sur la validation des dates.
 */
class AvailabilityDateValidator
{
    public function __construct(
        private readonly TranslatorInterface $translator
    ) {}

    /**
     * Valide une liste de dates pour la duplication.
     *
     * @param array<string> $dates Liste des dates au format string
     *
     * @return array{valid: array<DateTimeImmutable>, errors: array<string>}
     */
    public function validateDates(array $dates): array
    {
        $validDates = [];
        $errors = [];

        foreach ($dates as $dateString) {
            try {
                $date = new DateTimeImmutable($dateString);

                $validationResult = $this->validateSingleDate($date);
                if (null !== $validationResult) {
                    $errors[] = $validationResult;
                    continue;
                }

                $validDates[] = $date;
            } catch (\Exception $e) {
                $errors[] = sprintf(
                    'Format de date invalide : %s (%s)',
                    $dateString,
                    $e->getMessage()
                );
            }
        }

        return [
            'valid' => $validDates,
            'errors' => $errors
        ];
    }

    /**
     * Valide une seule date.
     *
     * @return string|null Message d'erreur ou null si valide
     */
    private function validateSingleDate(DateTimeImmutable $date): ?string
    {
        // Vérifier que la date n'est pas dans le passé
        if ($date < new DateTimeImmutable('today')) {
            return $this->translator->trans(
                'availability.messages.error.past_date_ignored',
                ['%date%' => $date->format('d/m/Y')],
                'availability'
            );
        }

        // Vérifier que la date n'est pas trop loin (max 6 mois)
        if ($date > new DateTimeImmutable('+6 months')) {
            return $this->translator->trans(
                'availability.messages.error.future_date_limit',
                ['%date%' => $date->format('d/m/Y')],
                'availability'
            );
        }

        return null;
    }

    /**
     * Valide le nombre de dates sélectionnées.
     */
    public function validateDateCount(array $dates, int $maxDuplications = 50): void
    {
        if (count($dates) > $maxDuplications) {
            throw new InvalidArgumentException(
                $this->translator->trans(
                    'availability.messages.error.too_many_duplications',
                    [],
                    'availability'
                )
            );
        }
    }
}
