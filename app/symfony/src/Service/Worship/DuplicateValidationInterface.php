<?php

namespace App\Service\Worship;

/**
 * Interface pour la validation des données de duplication de worship.
 */
interface DuplicateValidationInterface
{
    /**
     * Valide les données de duplication selon les règles métier.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationData(array $formData): array;
}
