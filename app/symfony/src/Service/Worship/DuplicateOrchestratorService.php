<?php

namespace App\Service\Worship;

use App\Entity\Worship;
use App\Manager\WorshipManager;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service d'orchestration pour la duplication de worships.
 */
class DuplicateOrchestratorService implements DuplicateOrchestratorInterface
{
    public function __construct(
        private readonly DuplicateValidationInterface $validationService,
        private readonly RecurrenceGeneratorInterface $recurrenceGenerator,
        private readonly WorshipManager $worshipManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Orchestre le processus complet de duplication.
     *
     * @param array<string, mixed> $formData
     */
    public function processDuplication(
        Worship $originalWorship,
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
            $result = $this->worshipManager->duplicateWorship(
                $originalWorship,
                $selectedDates,
                $formData['keepOriginalTimes'] ?? true,
                $formData['newStartTime'] ?? null,
                $formData['newEndTime'] ?? null,
                $formData['duplicateInvites'] ?? false,
                $formData['duplicatePhotos'] ?? false // Utiliser false par défaut comme dans le formulaire
            );

            return DuplicationResult::createFromManagerResult($result);
        } catch (\Exception $e) {
            $errorMessage = $this->translator->trans(
                'worship.messages.error.duplication_failed',
                ['%message%' => $e->getMessage()],
                'worship'
            );

            return DuplicationResult::createError([$errorMessage]);
        }
    }

    /**
     * Estime le nombre de duplications qui seraient créées avec les données fournies.
     *
     * @param array<string, mixed> $formData
     */
    public function estimateDuplicationCount(Worship $worship, array $formData): int
    {
        // Validation des données avant estimation
        $validationErrors = $this->validateFormData($formData);
        if (!empty($validationErrors)) {
            return 0; // Aucune duplication possible si les données sont invalides
        }

        try {
            $selectedDates = $this->prepareSelectedDates($formData);

            return count($selectedDates);
        } catch (\Exception) {
            return 0;
        }
    }

    /**
     * Valide les données de base du formulaire.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string>
     */
    private function validateFormData(array $formData): array
    {
        $errors = [];

        if (!isset($formData['selectionMode'])) {
            $errors[] = $this->translator->trans(
                'worship.validation.selection_mode_required',
                [],
                'worship'
            );
        }

        return $errors;
    }

    /**
     * Prépare la liste des dates sélectionnées selon le mode choisi.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<\DateTime>
     */
    private function prepareSelectedDates(array $formData): array
    {
        $selectionMode = $formData['selectionMode'] ?? 'manual';

        if ('manual' === $selectionMode) {
            return $this->prepareManualDates($formData);
        }

        return $this->prepareRecurrenceDates($formData);
    }

    /**
     * Prépare les dates sélectionnées manuellement.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<\DateTime>
     */
    private function prepareManualDates(array $formData): array
    {
        $selectedDatesString = $formData['selectedDates'] ?? '';
        if (empty($selectedDatesString)) {
            return [];
        }

        $dates = [];

        // Tenter de décoder JSON d'abord, sinon utiliser explode comme fallback
        $decodedDates = json_decode($selectedDatesString, true);
        if (JSON_ERROR_NONE === json_last_error() && is_array($decodedDates)) {
            $dateStrings = $decodedDates;
        } else {
            // Fallback pour le format CSV
            $dateStrings = explode(',', $selectedDatesString);
        }

        foreach ($dateStrings as $dateString) {
            $dateString = trim($dateString);
            if (empty($dateString)) {
                continue;
            }

            try {
                $dates[] = new \DateTime($dateString);
            } catch (\Exception) {
                // Ignore les dates invalides
            }
        }

        return $dates;
    }

    /**
     * Prépare les dates selon la récurrence configurée.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<\DateTime>
     */
    private function prepareRecurrenceDates(array $formData): array
    {
        $recurrenceType = $formData['recurrenceType'] ?? null;
        $recurrenceDay = $formData['recurrenceDay'] ?? null;
        $startDate = $formData['recurrenceStartDate'] ?? null;
        $endDate = $formData['recurrenceEndDate'] ?? null;

        // Debug temporaire
        error_log("DEBUG RecurrenceData: type={$recurrenceType}, day={$recurrenceDay}, start=".($startDate ? $startDate->format('Y-m-d') : 'null').', end='.($endDate ? $endDate->format('Y-m-d') : 'null'));

        if (!$recurrenceType || null === $recurrenceDay || !$startDate || !$endDate) {
            error_log('DEBUG: Missing recurrence data, returning empty array');

            return [];
        }

        // Convertir les dates en DateTimeImmutable si nécessaire
        if (!$startDate instanceof \DateTimeImmutable) {
            $startDate = \DateTimeImmutable::createFromInterface($startDate);
        }

        if (!$endDate instanceof \DateTimeImmutable) {
            $endDate = \DateTimeImmutable::createFromInterface($endDate);
        }

        // Appel avec les bons paramètres dans le bon ordre
        $dateStrings = $this->recurrenceGenerator->generateDates(
            $startDate,
            $endDate,
            $recurrenceType,
            ['dayOfWeek' => $recurrenceDay]
        );

        error_log('DEBUG: Generated '.count($dateStrings).' date strings: '.implode(', ', $dateStrings));

        // Convertir les chaînes de date en objets DateTime
        $dates = [];
        foreach ($dateStrings as $dateString) {
            try {
                $dates[] = new \DateTime($dateString);
            } catch (\Exception) {
                // Ignore les dates invalides
            }
        }

        error_log('DEBUG: Converted to '.count($dates).' DateTime objects');

        return $dates;
    }
}
