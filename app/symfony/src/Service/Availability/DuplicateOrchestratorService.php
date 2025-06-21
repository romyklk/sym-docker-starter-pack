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
        // 1. Validation des données de formulaire
        $validationErrors = $this->validateFormData($formData);
        if (!empty($validationErrors)) {
            return DuplicationResult::createFromValidationErrors($validationErrors);
        }

        // 2. Validation métier des données
        $validationErrors = $this->validationService->validateDuplicationData($formData);
        if (!empty($validationErrors)) {
            return DuplicationResult::createFromValidationErrors($validationErrors);
        }

        try {
            // 3. Préparation des dates à dupliquer
            $selectedDates = $this->prepareSelectedDates($formData);

            // 4. Exécution de la duplication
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
     * Estime le nombre de duplications qui seraient créées avec les données fournies.
     *
     * @param array<string, mixed> $formData
     */
    public function estimateDuplicationCount(Availability $availability, array $formData): int
    {
        // Validation des données avant estimation
        $validationErrors = $this->validateFormData($formData);
        if (!empty($validationErrors)) {
            return 0; // Aucune duplication possible si les données sont invalides
        }

        try {
            $selectedDatesArray = $this->getSelectedDatesArray($formData);

            return count($selectedDatesArray);
        } catch (\Exception $e) {
            return 0; // En cas d'erreur, aucune duplication estimée
        }
    }

    /**
     * Valide les données du formulaire avant traitement.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string> Tableau des erreurs de validation
     */
    private function validateFormData(array $formData): array
    {
        $errors = [];

        $selectionMode = $formData['selectionMode'] ?? null;
        if (empty($selectionMode)) {
            $errors[] = $this->translator->trans('availability.messages.error.invalid_selection_mode', [], 'availability');

            return $errors; // Pas la peine de continuer si le mode n'est pas défini
        }

        if ('recurrence' === $selectionMode) {
            // Validation du type de récurrence
            $recurrenceType = $formData['recurrenceType'] ?? null;
            if (empty($recurrenceType)) {
                $errors[] = $this->translator->trans('availability.messages.error.missing_recurrence_type', [], 'availability');
            }

            // Validation du jour de la semaine - vérifier que c'est un entier valide (0-6)
            $recurrenceDay = $formData['recurrenceDay'] ?? null;
            if (null === $recurrenceDay || '' === $recurrenceDay || !is_numeric($recurrenceDay) || $recurrenceDay < 0 || $recurrenceDay > 6) {
                $errors[] = $this->translator->trans('availability.messages.error.missing_recurrence_day', [], 'availability');
            }

            // Validation des dates
            if (!isset($formData['recurrenceStartDate']) || !$formData['recurrenceStartDate'] instanceof \DateTimeInterface) {
                $errors[] = $this->translator->trans('availability.messages.error.missing_start_date', [], 'availability');
            }

            if (!isset($formData['recurrenceEndDate']) || !$formData['recurrenceEndDate'] instanceof \DateTimeInterface) {
                $errors[] = $this->translator->trans('availability.messages.error.missing_end_date', [], 'availability');
            }
        } elseif ('manual' === $selectionMode) {
            // Validation pour la sélection manuelle
            if (empty($formData['selectedDates'])) {
                $errors[] = $this->translator->trans('availability.messages.error.no_dates_selected', [], 'availability');
            }
        }

        return $errors;
    }

    /**
     * Récupère les dates sélectionnées sous forme de tableau.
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
     * Prépare les dates sélectionnées selon le mode choisi.
     *
     * @param array<string, mixed> $formData
     */
    private function prepareSelectedDates(array $formData): string
    {
        if ('manual' === $formData['selectionMode']) {
            return $formData['selectedDates'];
        }

        if ('recurrence' === $formData['selectionMode']) {
            $dates = $this->getSelectedDatesArray($formData);

            return json_encode($dates);
        }

        throw new \InvalidArgumentException($this->translator->trans('availability.messages.error.invalid_selection_mode', [], 'availability'));
    }
}
