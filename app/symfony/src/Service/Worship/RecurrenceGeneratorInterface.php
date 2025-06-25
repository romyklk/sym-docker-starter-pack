<?php

namespace App\Service\Worship;

/**
 * Interface pour la génération de dates récurrentes pour les worships.
 */
interface RecurrenceGeneratorInterface
{
    /**
     * Génère une liste de dates basée sur un pattern de récurrence.
     *
     * @param \DateTimeImmutable   $startDate Date de début
     * @param \DateTimeImmutable   $endDate   Date de fin
     * @param string               $pattern   Pattern de récurrence ('weekly', 'monthly', etc.)
     * @param array<string, mixed> $options   Options supplémentaires (jour de la semaine, etc.)
     *
     * @return array<string> Liste des dates au format Y-m-d
     */
    public function generateDates(
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate,
        string $pattern,
        array $options = [],
    ): array;

    /**
     * Valide un pattern de récurrence.
     */
    public function isValidPattern(string $pattern): bool;

    /**
     * Retourne les patterns de récurrence supportés.
     *
     * @return array<string, string> Pattern => Label
     */
    public function getSupportedPatterns(): array;
}
