<?php

namespace App\Service\Worship;

use App\Entity\Worship;

/**
 * Interface pour l'orchestration de la duplication de worship.
 */
interface DuplicateOrchestratorInterface
{
    /**
     * Orchestre le processus complet de duplication.
     *
     * @param array<string, mixed> $formData
     */
    public function processDuplication(Worship $originalWorship, array $formData): DuplicationResult;

    /**
     * Estime le nombre de duplications qui seraient créées.
     *
     * @param array<string, mixed> $formData
     */
    public function estimateDuplicationCount(Worship $worship, array $formData): int;
}
