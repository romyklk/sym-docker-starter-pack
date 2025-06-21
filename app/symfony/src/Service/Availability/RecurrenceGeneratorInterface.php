<?php

namespace App\Service\Availability;

/**
 * Interface pour les générateurs de récurrence.
 *
 * Principe DIP : Dépendre d'abstractions, pas d'implémentations concrètes.
 * Principe ISP : Interface spécifique à un besoin précis.
 */
interface RecurrenceGeneratorInterface
{
    /**
     * Génère les dates de récurrence selon les paramètres donnés.
     *
     * @param string             $recurrenceType Type de récurrence
     * @param int                $recurrenceDay  Jour de la semaine (0-6)
     * @param \DateTimeInterface $startDate      Date de début
     * @param \DateTimeInterface $endDate        Date de fin
     *
     * @return string[] Liste des dates au format ISO (Y-m-d)
     *
     * @throws \InvalidArgumentException Si les paramètres sont invalides
     */
    public function generateRecurrenceDates(
        string $recurrenceType,
        int $recurrenceDay,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
    ): array;
}
