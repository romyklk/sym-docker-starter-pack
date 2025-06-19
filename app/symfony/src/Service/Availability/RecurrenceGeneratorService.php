<?php

namespace App\Service\Availability;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service de génération de dates de récurrence.
 *
 * Principe SRP : Responsable uniquement de la génération des dates selon les règles de récurrence.
 * Principe OCP : Ouvert à l'extension (nouveaux types de récurrence) mais fermé à la modification.
 */
class RecurrenceGeneratorService implements RecurrenceGeneratorInterface
{
    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly CacheInterface $cache,
    ) {
    }

    /**
     * Génère les dates de récurrence selon les paramètres donnés avec cache.
     *
     * @param string             $recurrenceType Type de récurrence (weekly, biweekly, monthly)
     * @param int                $recurrenceDay  Jour de la semaine (0=dimanche, 1=lundi, etc.)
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
    ): array {
        $this->validateParameters($recurrenceType, $recurrenceDay, $startDate, $endDate);

        $cacheKey = $this->getCacheKey($recurrenceType, $recurrenceDay, $startDate, $endDate);

        // Utiliser le cache pour éviter les recalculs
        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($recurrenceType, $recurrenceDay, $startDate, $endDate) {
            $item->expiresAfter(3600); // Cache pendant 1 heure

            return $this->generateRecurrenceDatesInternal($recurrenceType, $recurrenceDay, $startDate, $endDate);
        });
    }

    /**
     * Génère la clé de cache pour les paramètres donnés.
     */
    private function getCacheKey(string $recurrenceType, int $recurrenceDay, \DateTimeInterface $startDate, \DateTimeInterface $endDate): string
    {
        return sprintf(
            'recurrence_%s_%d_%s_%s',
            $recurrenceType,
            $recurrenceDay,
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );
    }

    /**
     * Génération interne des dates de récurrence (sans cache).
     *
     * @return string[] Liste des dates au format ISO (Y-m-d)
     */
    private function generateRecurrenceDatesInternal(
        string $recurrenceType,
        int $recurrenceDay,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
    ): array {
        $dates = [];
        $current = new \DateTimeImmutable($startDate->format('Y-m-d'));
        $end = new \DateTimeImmutable($endDate->format('Y-m-d'));

        // Trouver la première occurrence du jour demandé
        $current = $this->findFirstOccurrence($current, $recurrenceDay, $end);

        if ($current > $end) {
            return [];
        }

        // Générer les dates selon le type de récurrence
        while ($current <= $end) {
            $dates[] = $current->format('Y-m-d');
            $current = $this->getNextOccurrence($current, $recurrenceType, $recurrenceDay, $end);

            if (!$current) {
                break;
            }
        }

        return $dates;
    }

    /**
     * Valide les paramètres d'entrée.
     *
     * @throws \InvalidArgumentException
     */
    private function validateParameters(
        string $recurrenceType,
        int $recurrenceDay,
        \DateTimeInterface $startDate,
        \DateTimeInterface $endDate,
    ): void {
        $validTypes = ['weekly', 'biweekly', 'monthly'];
        if (!in_array($recurrenceType, $validTypes, true)) {
            throw new \InvalidArgumentException($this->translator->trans('availability.messages.error.invalid_recurrence_type', ['%type%' => $recurrenceType], 'availability'));
        }

        if ($recurrenceDay < 0 || $recurrenceDay > 6) {
            throw new \InvalidArgumentException($this->translator->trans('availability.messages.error.invalid_weekday', ['%day%' => $recurrenceDay], 'availability'));
        }

        if ($startDate >= $endDate) {
            throw new \InvalidArgumentException($this->translator->trans('availability.validation.end_after_start', [], 'availability'));
        }
    }

    /**
     * Trouve la première occurrence du jour demandé à partir de la date donnée.
     */
    private function findFirstOccurrence(
        \DateTimeImmutable $current,
        int $recurrenceDay,
        \DateTimeImmutable $end,
    ): \DateTimeImmutable {
        $attempts = 0;
        while ((int) $current->format('w') !== $recurrenceDay && $current <= $end && $attempts < 7) {
            $current = $current->modify('+1 day');
            ++$attempts;
        }

        return $current;
    }

    /**
     * Calcule la prochaine occurrence selon le type de récurrence.
     */
    private function getNextOccurrence(
        \DateTimeImmutable $current,
        string $recurrenceType,
        int $recurrenceDay,
        \DateTimeImmutable $end,
    ): ?\DateTimeImmutable {
        switch ($recurrenceType) {
            case 'weekly':
                return $current->modify('+1 week');

            case 'biweekly':
                return $current->modify('+2 weeks');

            case 'monthly':
                return $this->getNextMonthlyOccurrence($current, $recurrenceDay, $end);

            default:
                return null;
        }
    }

    /**
     * Calcule la prochaine occurrence mensuelle.
     */
    private function getNextMonthlyOccurrence(
        \DateTimeImmutable $current,
        int $recurrenceDay,
        \DateTimeImmutable $end,
    ): ?\DateTimeImmutable {
        $next = $current->modify('+1 month');

        // S'assurer qu'on reste sur le même jour de la semaine
        $attempts = 0;
        while ((int) $next->format('w') !== $recurrenceDay && $next <= $end && $attempts < 7) {
            $next = $next->modify('+1 day');
            ++$attempts;
        }

        // Si on n'a pas trouvé le bon jour dans la semaine, essayer le mois suivant
        if ($attempts >= 7) {
            return $this->getNextMonthlyOccurrence($current->modify('+1 month'), $recurrenceDay, $end);
        }

        return $next <= $end ? $next : null;
    }
}
