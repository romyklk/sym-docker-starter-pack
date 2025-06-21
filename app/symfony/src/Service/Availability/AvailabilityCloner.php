<?php

namespace App\Service\Availability;

use App\Entity\Availability;
use DateTimeImmutable;
use DateTimeInterface;

/**
 * Service responsable du clonage d'availabilities.
 * 
 * Respecte le principe SRP en se concentrant uniquement sur la création de nouvelles instances.
 */
class AvailabilityCloner
{
    /**
     * Clone une availability avec de nouvelles dates.
     */
    public function clone(
        Availability $original,
        DateTimeImmutable $newDateStart,
        DateTimeImmutable $newDateEnd
    ): Availability {
        $clone = new Availability();

        // Copier tous les champs sauf les dates
        $clone->setName($original->getName());
        $clone->setColor($original->getColor());
        $clone->setMaxMeeting($original->getMaxMeeting());
        $clone->setDescription($original->getDescription());
        $clone->setEntite($original->getEntite());
        $clone->setCreatedBy($original->getCreatedBy());
        $clone->setMember($original->getMember());

        // Définir les nouvelles dates
        $clone->setDateStart($newDateStart);
        $clone->setDateEnd($newDateEnd);

        return $clone;
    }

    /**
     * Calcule les nouvelles dates basées sur une date cible et les horaires.
     *
     * @return array{start: DateTimeImmutable, end: DateTimeImmutable}
     */
    public function calculateNewDates(
        DateTimeImmutable $targetDate,
        bool $keepOriginalTimes,
        DateTimeInterface $originalStart,
        DateTimeInterface $originalEnd,
        ?DateTimeInterface $newStartTime = null,
        ?DateTimeInterface $newEndTime = null
    ): array {
        if ($keepOriginalTimes) {
            $newDateStart = $targetDate->setTime(
                (int) $originalStart->format('H'),
                (int) $originalStart->format('i'),
                (int) $originalStart->format('s')
            );
            $newDateEnd = $targetDate->setTime(
                (int) $originalEnd->format('H'),
                (int) $originalEnd->format('i'),
                (int) $originalEnd->format('s')
            );
        } else {
            if (!$newStartTime || !$newEndTime) {
                throw new \InvalidArgumentException('Les nouvelles heures sont requises');
            }

            $newDateStart = $targetDate->setTime(
                (int) $newStartTime->format('H'),
                (int) $newStartTime->format('i'),
                0  // Reset des secondes pour cohérence
            );
            $newDateEnd = $targetDate->setTime(
                (int) $newEndTime->format('H'),
                (int) $newEndTime->format('i'),
                0  // Reset des secondes pour cohérence
            );
        }

        return [
            'start' => $newDateStart,
            'end' => $newDateEnd
        ];
    }
}
