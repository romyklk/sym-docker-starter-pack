<?php

namespace App\Service\Availability;

use App\Entity\Availability;
use App\Manager\AvailabilityManager;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service d'orchestration pour la duplication d'availabilities.
 * 
 * Principe SRP : Responsable de l'orchestration du processus de duplication.
 * Principe DIP : Dépend d'abstractions (interfaces) plutôt que d'implémentations concrètes.
 */
class DuplicateOrchestratorService
{
    public function __construct(
        private readonly DuplicateValidationInterface $validationService,
        private readonly RecurrenceGeneratorInterface $recurrenceGenerator,
        private readonly AvailabilityManager $availabilityManager,
        private readonly TranslatorInterface $translator,
    ) {}

    /**
     * Orchestre le processus complet de duplication.
     *
     * @param Availability         $originalAvailability
     * @param array<string, mixed> $formData
     *
     * @return DuplicationResult
     */
    public function processDuplication(
        Availability $originalAvailability,
        array $formData
    ): DuplicationResult {
        // 1. Validation des données
        $validationErrors = $this->validationService->validateDuplicationData($formData);
        if (!empty($validationErrors)) {
            return DuplicationResult::createFromValidationErrors($validationErrors);
        }

        try {
            // 2. Préparation des dates à dupliquer
            $selectedDates = $this->prepareSelectedDates($formData);

            // 3. Exécution de la duplication
            $result = $this->availabilityManager->duplicateAvailability(
                $originalAvailability,
                $selectedDates,
                $formData['keepOriginalTimes'] ?? true,
                $formData['newStartTime'] ?? null,
                $formData['newEndTime'] ?? null
            );

            return DuplicationResult::createFromManagerResult($result);
        } catch (\Exception $e) {
            $errorMessage = $this->translator->trans(
                'availability.messages.error.duplication_failed',
                ['%message%' => $e->getMessage()],
                'availability'
            );
            return DuplicationResult::createError([$errorMessage]);
        }
    }

    /**
     * Prépare les dates sélectionnées selon le mode choisi.
     */
    private function prepareSelectedDates(array $formData): string
    {
        if ('manual' === $formData['selectionMode']) {
            return $formData['selectedDates'];
        }

        if ('recurrence' === $formData['selectionMode']) {
            $dates = $this->recurrenceGenerator->generateRecurrenceDates(
                $formData['recurrenceType'],
                $formData['recurrenceDay'],
                $formData['recurrenceStartDate'],
                $formData['recurrenceEndDate']
            );

            return json_encode($dates);
        }

        throw new \InvalidArgumentException(
            $this->translator->trans('availability.messages.error.invalid_selection_mode', [], 'availability')
        );
    }
}
