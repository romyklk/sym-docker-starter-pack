<?php

namespace App\Service\Worship;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service de validation pour la duplication de worship.
 */
class DuplicateValidationService implements DuplicateValidationInterface
{
    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Valide les données de duplication selon les règles métier.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationData(array $formData): array
    {
        $errors = [];
        $selectionMode = $formData['selectionMode'] ?? 'manual';

        if ('manual' === $selectionMode) {
            $errors = array_merge($errors, $this->validateManualSelection($formData));
        } else {
            $errors = array_merge($errors, $this->validateRecurrenceSelection($formData));
        }

        $errors = array_merge($errors, $this->validateTimeConfiguration($formData));

        return $errors;
    }

    /**
     * Valide la sélection manuelle de dates.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string>
     */
    private function validateManualSelection(array $formData): array
    {
        $errors = [];
        $selectedDates = $formData['selectedDates'] ?? '';

        if (empty($selectedDates)) {
            $errors[] = $this->translator->trans(
                'worship.validation.manual_dates_required',
                [],
                'worship'
            );

            return $errors;
        }

        // Valider chaque date sélectionnée
        $dateStrings = [];

        // Tenter de décoder JSON d'abord, sinon utiliser explode comme fallback
        $decodedDates = json_decode($selectedDates, true);
        if (JSON_ERROR_NONE === json_last_error() && is_array($decodedDates)) {
            $dateStrings = $decodedDates;
        } else {
            // Fallback pour le format CSV
            $dateStrings = explode(',', $selectedDates);
        }

        // Vérifier qu'il y a au moins une date après décodage
        if (empty($dateStrings) || (1 === count($dateStrings) && empty(trim($dateStrings[0])))) {
            $errors[] = $this->translator->trans(
                'worship.validation.manual_dates_required',
                [],
                'worship'
            );

            return $errors;
        }

        $validDates = [];

        foreach ($dateStrings as $dateString) {
            $dateString = trim($dateString);
            if (empty($dateString)) {
                continue;
            }

            try {
                $date = new \DateTime($dateString);
                $now = new \DateTime();

                if ($date < $now->setTime(0, 0, 0)) {
                    $errors[] = $this->translator->trans(
                        'worship.validation.past_date_not_allowed',
                        ['%date%' => $date->format('d/m/Y')],
                        'worship'
                    );
                } else {
                    $validDates[] = $date;
                }
            } catch (\Exception) {
                $errors[] = $this->translator->trans(
                    'worship.validation.invalid_date_format',
                    ['%date%' => $dateString],
                    'worship'
                );
            }
        }

        // Vérifier qu'il y a au moins une date valide
        if (empty($validDates) && empty($errors)) {
            $errors[] = $this->translator->trans(
                'worship.validation.no_valid_dates',
                [],
                'worship'
            );
        }

        return $errors;
    }

    /**
     * Valide la configuration de récurrence.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string>
     */
    private function validateRecurrenceSelection(array $formData): array
    {
        $errors = [];

        $recurrenceType = $formData['recurrenceType'] ?? null;
        $recurrenceDay = $formData['recurrenceDay'] ?? null;
        $startDate = $formData['recurrenceStartDate'] ?? null;
        $endDate = $formData['recurrenceEndDate'] ?? null;

        if (empty($recurrenceType)) {
            $errors[] = $this->translator->trans(
                'worship.validation.recurrence_type_required',
                [],
                'worship'
            );
        }

        if (null === $recurrenceDay) {
            $errors[] = $this->translator->trans(
                'worship.validation.recurrence_day_required',
                [],
                'worship'
            );
        }

        if (!$startDate) {
            $errors[] = $this->translator->trans(
                'worship.validation.recurrence_start_date_required',
                [],
                'worship'
            );
        }

        if (!$endDate) {
            $errors[] = $this->translator->trans(
                'worship.validation.recurrence_end_date_required',
                [],
                'worship'
            );
        }

        // Valider la cohérence des dates
        if ($startDate && $endDate) {
            if ($startDate >= $endDate) {
                $errors[] = $this->translator->trans(
                    'worship.validation.end_date_before_start',
                    [],
                    'worship'
                );
            }

            $now = new \DateTime();
            if ($startDate < $now->setTime(0, 0, 0)) {
                $errors[] = $this->translator->trans(
                    'worship.validation.start_date_past',
                    [],
                    'worship'
                );
            }

            // Vérifier la limite de 6 mois
            $maxDate = new \DateTime('+6 months');
            if ($endDate > $maxDate) {
                $errors[] = $this->translator->trans(
                    'worship.validation.end_date_too_far',
                    [],
                    'worship'
                );
            }
        }

        return $errors;
    }

    /**
     * Valide la configuration des horaires.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string>
     */
    private function validateTimeConfiguration(array $formData): array
    {
        $errors = [];
        $keepOriginalTimes = $formData['keepOriginalTimes'] ?? true;

        if (!$keepOriginalTimes) {
            $newStartTime = $formData['newStartTime'] ?? null;
            $newEndTime = $formData['newEndTime'] ?? null;

            if (!$newStartTime) {
                $errors[] = $this->translator->trans(
                    'worship.validation.new_start_time_required',
                    [],
                    'worship'
                );
            }

            if (!$newEndTime) {
                $errors[] = $this->translator->trans(
                    'worship.validation.new_end_time_required',
                    [],
                    'worship'
                );
            }

            if ($newStartTime && $newEndTime && $newStartTime >= $newEndTime) {
                $errors[] = $this->translator->trans(
                    'worship.validation.end_time_before_start',
                    [],
                    'worship'
                );
            }
        }

        return $errors;
    }
}
