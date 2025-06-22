<?php

namespace App\Service\Worship;

/**
 * Service de génération de dates récurrentes pour les worships.
 */
class RecurrenceGeneratorService implements RecurrenceGeneratorInterface
{
    private const SUPPORTED_PATTERNS = [
        'weekly' => 'Hebdomadaire',
        'biweekly' => 'Toutes les deux semaines',
        'monthly' => 'Mensuel',
        'quarterly' => 'Trimestriel',
    ];

    /**
     * {@inheritdoc}
     */
    public function generateDates(
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate,
        string $pattern,
        array $options = []
    ): array {
        if (!$this->isValidPattern($pattern)) {
            throw new \InvalidArgumentException("Pattern de récurrence non supporté : {$pattern}");
        }

        if ($startDate > $endDate) {
            throw new \InvalidArgumentException('La date de début doit être antérieure à la date de fin');
        }

        $dates = [];
        $currentDate = $startDate;

        while ($currentDate <= $endDate) {
            $dates[] = $currentDate->format('Y-m-d');
            $currentDate = $this->getNextDate($currentDate, $pattern, $options);
        }

        return $dates;
    }

    /**
     * {@inheritdoc}
     */
    public function isValidPattern(string $pattern): bool
    {
        return array_key_exists($pattern, self::SUPPORTED_PATTERNS);
    }

    /**
     * {@inheritdoc}
     */
    public function getSupportedPatterns(): array
    {
        return self::SUPPORTED_PATTERNS;
    }

    /**
     * Calcule la prochaine date selon le pattern.
     */
    private function getNextDate(
        \DateTimeImmutable $currentDate,
        string $pattern,
        array $options = []
    ): \DateTimeImmutable {
        return match ($pattern) {
            'weekly' => $currentDate->modify('+1 week'),
            'biweekly' => $currentDate->modify('+2 weeks'),
            'monthly' => $this->getNextMonthlyDate($currentDate, $options),
            'quarterly' => $currentDate->modify('+3 months'),
            default => throw new \InvalidArgumentException("Pattern non supporté : {$pattern}")
        };
    }

    /**
     * Calcule la prochaine date mensuelle.
     */
    private function getNextMonthlyDate(\DateTimeImmutable $currentDate, array $options): \DateTimeImmutable
    {
        // Si un jour spécifique est défini dans les options
        if (isset($options['dayOfMonth']) && is_int($options['dayOfMonth'])) {
            $dayOfMonth = $options['dayOfMonth'];
            $nextMonth = $currentDate->modify('+1 month');

            // Gérer les cas où le jour n'existe pas dans le mois suivant (ex: 31 février)
            $lastDayOfMonth = (int) $nextMonth->format('t');
            $targetDay = min($dayOfMonth, $lastDayOfMonth);

            return $nextMonth->setDate(
                (int) $nextMonth->format('Y'),
                (int) $nextMonth->format('m'),
                $targetDay
            );
        }

        // Par défaut, même jour du mois suivant
        return $currentDate->modify('+1 month');
    }
}
