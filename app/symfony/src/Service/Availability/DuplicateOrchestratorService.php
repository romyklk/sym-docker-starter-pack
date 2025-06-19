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
    ) {
    }

    /**
     * Orchestre le processus complet de duplication.
     *
     * @param array<string, mixed> $formData
     */
    public function processDuplication(
        Availability $originalAvailability,
        array $formData,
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
     *
     * @param array<string, mixed> $formData
     */
    private function prepareSelectedDates(array $formData): string
    {
        $dates = $this->getSelectedDatesArray($formData);

        return json_encode($dates);
    }

    /**
     * Récupère les dates sélectionnées sous forme d'array.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string>
     */
    private function getSelectedDatesArray(array $formData): array
    {
        if ('manual' === $formData['selectionMode']) {
            // Les dates manuelles arrivent déjà en JSON du contrôleur Stimulus
            $selectedDatesJson = $formData['selectedDates'] ?? '[]';
            $dates = json_decode($selectedDatesJson, true);

            return is_array($dates) ? $dates : [];
        }

        if ('recurrence' === $formData['selectionMode']) {
            return $this->recurrenceGenerator->generateRecurrenceDates(
                $formData['recurrenceType'],
                $formData['recurrenceDay'],
                $formData['recurrenceStartDate'],
                $formData['recurrenceEndDate']
            );
        }

        throw new \InvalidArgumentException($this->translator->trans('availability.messages.error.invalid_selection_mode', [], 'availability'));
    }

    /**
     * Estime le nombre de duplications qui seraient créées avec les données fournies.
     *
     * @param array<string, mixed> $formData
     */
    public function estimateDuplicationCount(Availability $originalAvailability, array $formData): int
    {
        try {
            $selectedDates = $this->getSelectedDatesArray($formData);

            return count($selectedDates);
        } catch (\Exception) {
            // En cas d'erreur dans la préparation, retourner 0 pour éviter les problèmes
            return 0;
        }
    }
}
