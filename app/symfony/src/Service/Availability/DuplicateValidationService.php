<?php

namespace App\Service\Availability;

use App\DTO\DuplicationRequestDTO;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service de validation pour la duplication d'availabilities.
 * 
 * Principe SRP (Single Responsibility Principle) : 
 * Ce service a une seule responsabilité : valider les données de duplication.
 */
class DuplicateValidationService implements DuplicateValidationInterface
{
    private const MAX_FUTURE_MONTHS = 6;

    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {}

    /**
     * Valide les données du formulaire de duplication.
     *
     * @param array<string, mixed> $formData
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationData(array $formData): array
    {
        $request = DuplicationRequestDTO::fromFormData($formData);
        return $this->validateDuplicationRequest($request);
    }

    /**
     * Valide un DTO de duplication (version typée).
     *
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationRequest(DuplicationRequestDTO $request): array
    {
        $errors = [];

        if ($request->isManualMode()) {
            $errors = array_merge($errors, $this->validateManualMode($request));
        } elseif ($request->isRecurrenceMode()) {
            $errors = array_merge($errors, $this->validateRecurrenceMode($request));
        }

        $errors = array_merge($errors, $this->validateTimeConfiguration($request));

        return $errors;
    }

    /**
     * Valide le mode de sélection manuelle.
     *
     * @return array<string>
     */
    private function validateManualMode(DuplicationRequestDTO $request): array
    {
        $errors = [];

        if (empty($request->selectedDates) || '[]' === $request->selectedDates) {
            $errors[] = $this->translator->trans('availability.validation.select_dates', [], 'availability');
        }

        return $errors;
    }

    /**
     * Valide le mode de récurrence.
     *
     * @return array<string>
     */
    private function validateRecurrenceMode(DuplicationRequestDTO $request): array
    {
        $errors = [];
        $missingFields = $this->getMissingRecurrenceFields($request);

        if (!empty($missingFields)) {
            $errors[] = $this->translator->trans(
                'availability.validation.missing_fields',
                ['%fields%' => implode(', ', $missingFields)],
                'availability'
            );
            return $errors;
        }

        $errors = array_merge($errors, $this->validateRecurrenceDates($request));

        return $errors;
    }

    /**
     * Identifie les champs manquants pour la récurrence.
     *
     * @return array<string>
     */
    private function getMissingRecurrenceFields(DuplicationRequestDTO $request): array
    {
        $missingFields = [];

        if (empty($request->recurrenceType)) {
            $missingFields[] = $this->translator->trans('availability.validation.recurrence_type_required', [], 'availability');
        }
        if (null === $request->recurrenceDay) {
            $missingFields[] = $this->translator->trans('availability.validation.recurrence_day_required', [], 'availability');
        }
        if (empty($request->recurrenceStartDate)) {
            $missingFields[] = $this->translator->trans('availability.validation.start_date_required', [], 'availability');
        }
        if (empty($request->recurrenceEndDate)) {
            $missingFields[] = $this->translator->trans('availability.validation.end_date_required', [], 'availability');
        }

        return $missingFields;
    }

    /**
     * Valide les dates de récurrence.
     *
     * @return array<string>
     */
    private function validateRecurrenceDates(DuplicationRequestDTO $request): array
    {
        $errors = [];

        if ($request->recurrenceStartDate && $request->recurrenceEndDate) {
            if ($request->recurrenceStartDate >= $request->recurrenceEndDate) {
                $errors[] = $this->translator->trans('availability.validation.end_after_start', [], 'availability');
            }

            $maxDate = new \DateTime('+' . self::MAX_FUTURE_MONTHS . ' months');
            if ($request->recurrenceStartDate > $maxDate || $request->recurrenceEndDate > $maxDate) {
                $errors[] = $this->translator->trans(
                    'availability.validation.future_limit',
                    ['%months%' => self::MAX_FUTURE_MONTHS],
                    'availability'
                );
            }
        }

        return $errors;
    }

    /**
     * Valide la configuration des horaires.
     *
     * @return array<string>
     */
    private function validateTimeConfiguration(DuplicationRequestDTO $request): array
    {
        $errors = [];

        if (!$request->keepOriginalTimes) {
            if (empty($request->newStartTime) || empty($request->newEndTime)) {
                $errors[] = $this->translator->trans('availability.validation.times_required', [], 'availability');
            } elseif ($request->newStartTime && $request->newEndTime && $request->newStartTime >= $request->newEndTime) {
                $errors[] = $this->translator->trans('availability.validation.end_time_after_start', [], 'availability');
            }
        }

        return $errors;
    }
}
