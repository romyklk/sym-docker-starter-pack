<?php

namespace App\Service\Availability;

use App\Entity\Availability;
use DateTimeInterface;
use Doctrine\ORM\EntityManagerInterface;
use InvalidArgumentException;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service principal orchestrant la duplication d'availabilities.
 * 
 * Respecte le principe de composition et délègue les responsabilités spécifiques
 * aux services appropriés (SRP, DIP).
 */
class AvailabilityDuplicationService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
        private readonly AvailabilityDateValidator $dateValidator,
        private readonly AvailabilityConflictChecker $conflictChecker,
        private readonly AvailabilityCloner $cloner
    ) {}

    /**
     * Duplique une availability sur plusieurs dates sélectionnées.
     *
     * @param Availability            $originalAvailability L'availability à dupliquer
     * @param string                  $selectedDatesJson    JSON des dates sélectionnées
     * @param bool                    $keepOriginalTimes    Garder les horaires originaux
     * @param DateTimeInterface|null $newStartTime         Nouvelle heure de début
     * @param DateTimeInterface|null $newEndTime           Nouvelle heure de fin
     *
     * @return array{success: int, errors: string[]} Résultat de la duplication
     */
    public function duplicate(
        Availability $originalAvailability,
        string $selectedDatesJson,
        bool $keepOriginalTimes = true,
        ?DateTimeInterface $newStartTime = null,
        ?DateTimeInterface $newEndTime = null,
    ): array {
        $result = [
            'success' => 0,
            'errors' => [],
        ];

        try {
            // Décoder et valider le format JSON
            $selectedDates = $this->parseSelectedDates($selectedDatesJson);

            // Valider le nombre de duplications
            $this->dateValidator->validateDateCount($selectedDates);

            // Valider les dates originales
            $this->validateOriginalDates($originalAvailability);

            // Valider toutes les dates sélectionnées
            $dateValidation = $this->dateValidator->validateDates($selectedDates);
            $result['errors'] = array_merge($result['errors'], $dateValidation['errors']);

            // Valider les duplications et vérifier les conflits
            $validDuplications = $this->validateDuplications(
                $originalAvailability,
                $dateValidation['valid'],
                $keepOriginalTimes,
                $newStartTime,
                $newEndTime,
                $result['errors']
            );

            // Si des erreurs, arrêter ici
            if (!empty($result['errors'])) {
                return $result;
            }

            // Procéder aux duplications dans une transaction
            $this->performDuplications($originalAvailability, $validDuplications, $result);
        } catch (\Exception $e) {
            $result['errors'][] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Parse et valide le JSON des dates sélectionnées.
     *
     * @return array<string>
     */
    private function parseSelectedDates(string $selectedDatesJson): array
    {
        $selectedDates = json_decode($selectedDatesJson, true);
        if (!is_array($selectedDates)) {
            throw new InvalidArgumentException('Format de dates invalide');
        }

        return $selectedDates;
    }

    /**
     * Valide que l'availability originale a des dates valides.
     */
    private function validateOriginalDates(Availability $originalAvailability): void
    {
        $originalStart = $originalAvailability->getDateStart();
        $originalEnd = $originalAvailability->getDateEnd();

        if (!$originalStart || !$originalEnd) {
            throw new InvalidArgumentException(
                $this->translator->trans(
                    'availability.messages.error.missing_original_dates',
                    [],
                    'availability'
                )
            );
        }
    }

    /**
     * Valide toutes les duplications possibles et retourne celles qui sont valides.
     *
     * @param array<\DateTimeImmutable> $validDates
     * @param array<string> $errors (passé par référence)
     *
     * @return array<array{targetDate: \DateTimeImmutable, newDateStart: \DateTimeImmutable, newDateEnd: \DateTimeImmutable, dateString: string}>
     */
    private function validateDuplications(
        Availability $originalAvailability,
        array $validDates,
        bool $keepOriginalTimes,
        ?DateTimeInterface $newStartTime,
        ?DateTimeInterface $newEndTime,
        array &$errors
    ): array {
        $validDuplications = [];
        $originalStart = $originalAvailability->getDateStart();
        $originalEnd = $originalAvailability->getDateEnd();

        foreach ($validDates as $targetDate) {
            try {
                // Calculer les nouvelles dates/heures
                $newDates = $this->cloner->calculateNewDates(
                    $targetDate,
                    $keepOriginalTimes,
                    $originalStart,
                    $originalEnd,
                    $newStartTime,
                    $newEndTime
                );

                // Vérifier les conflits
                $conflictError = $this->conflictChecker->checkConflict(
                    $originalAvailability,
                    $newDates['start'],
                    $newDates['end']
                );

                if (null !== $conflictError) {
                    $errors[] = $conflictError;
                    continue;
                }

                // Si on arrive ici, la duplication est valide
                $validDuplications[] = [
                    'targetDate' => $targetDate,
                    'newDateStart' => $newDates['start'],
                    'newDateEnd' => $newDates['end'],
                    'dateString' => $targetDate->format('Y-m-d')
                ];
            } catch (\Exception $e) {
                $errors[] = sprintf(
                    'Erreur pour la date %s : %s',
                    $targetDate->format('d/m/Y'),
                    $e->getMessage()
                );
            }
        }

        return $validDuplications;
    }

    /**
     * Effectue les duplications dans une transaction.
     *
     * @param array<array{targetDate: \DateTimeImmutable, newDateStart: \DateTimeImmutable, newDateEnd: \DateTimeImmutable, dateString: string}> $validDuplications
     * @param array{success: int, errors: array<string>} $result (passé par référence)
     */
    private function performDuplications(Availability $originalAvailability, array $validDuplications, array &$result): void
    {
        $this->entityManager->beginTransaction();

        try {
            foreach ($validDuplications as $duplication) {
                $newAvailability = $this->cloner->clone(
                    $originalAvailability,
                    $duplication['newDateStart'],
                    $duplication['newDateEnd']
                );

                $this->entityManager->persist($newAvailability);
                ++$result['success'];
            }

            $this->entityManager->flush();
            $this->entityManager->commit();

            // Vider le cache de l'EntityManager pour que les nouvelles availabilities 
            // soient visibles lors des prochaines vérifications de conflits
            $this->entityManager->clear();
        } catch (\Exception $e) {
            $this->entityManager->rollback();
            throw $e;
        }
    }
}
