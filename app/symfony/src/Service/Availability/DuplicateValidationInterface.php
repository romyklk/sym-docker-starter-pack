<?php

namespace App\Service\Availability;

use App\DTO\DuplicationRequestDTO;

/**
 * Interface pour les services de validation de duplication.
 *
 * Principe DIP : Dépendre d'abstractions, pas d'implémentations.
 * Principe ISP : Interface spécifique au domaine de validation.
 */
interface DuplicateValidationInterface
{
    /**
     * Valide les données du formulaire de duplication.
     *
     * @param array<string, mixed> $formData
     *
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationData(array $formData): array;

    /**
     * Valide un DTO de duplication (version typée).
     *
     * @return array<string> Liste des erreurs de validation
     */
    public function validateDuplicationRequest(DuplicationRequestDTO $request): array;
}
