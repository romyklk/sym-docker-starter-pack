<?php

namespace App\Service\Availability;

use App\Entity\Availability;
use App\Repository\AvailabilityRepository;
use DateTimeImmutable;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Service responsable de la vérification des conflits entre availabilities.
 * 
 * Respecte le principe SRP en se concentrant uniquement sur la détection de conflits.
 */
class AvailabilityConflictChecker
{
    public function __construct(
        private readonly AvailabilityRepository $availabilityRepository,
        private readonly TranslatorInterface $translator
    ) {}

    /**
     * Vérifie s'il y a un conflit avec une availability existante.
     *
     * @return string|null Message d'erreur ou null si pas de conflit
     */
    public function checkConflict(
        Availability $originalAvailability,
        DateTimeImmutable $newDateStart,
        DateTimeImmutable $newDateEnd
    ): ?string {
        return $this->checkConflictInternal($originalAvailability, $newDateStart, $newDateEnd, false);
    }

    /**
     * Vérifie s'il y a un conflit avec une requête fresh (non cachée).
     * Utile après des modifications récentes en base de données.
     *
     * @return string|null Message d'erreur ou null si pas de conflit
     */
    public function checkConflictFresh(
        Availability $originalAvailability,
        DateTimeImmutable $newDateStart,
        DateTimeImmutable $newDateEnd
    ): ?string {
        return $this->checkConflictInternal($originalAvailability, $newDateStart, $newDateEnd, true);
    }

    /**
     * Méthode interne pour vérifier les conflits.
     *
     * @param bool $useFreshQuery Si true, utilise une requête fresh (non cachée)
     *
     * @return string|null Message d'erreur ou null si pas de conflit
     */
    private function checkConflictInternal(
        Availability $originalAvailability,
        DateTimeImmutable $newDateStart,
        DateTimeImmutable $newDateEnd,
        bool $useFreshQuery = false
    ): ?string {
        // Vérifier d'abord si on essaie de dupliquer à la même date que l'original
        if ($this->isSameDateAsOriginal($originalAvailability, $newDateStart, $newDateEnd)) {
            return $this->translator->trans(
                'availability.messages.error.duplicate_exists',
                ['%date%' => $newDateStart->format('d/m/Y')],
                'availability'
            );
        }

        // Vérifier s'il existe déjà une autre availability avec les mêmes horaires
        $conflictingAvailability = $useFreshQuery
            ? $this->availabilityRepository->findConflictingAvailabilityFresh(
                $originalAvailability,
                $newDateStart,
                $newDateEnd
            )
            : $this->availabilityRepository->findConflictingAvailability(
                $originalAvailability,
                $newDateStart,
                $newDateEnd
            );

        if (null !== $conflictingAvailability) {
            return $this->translator->trans(
                'availability.messages.error.duplicate_exists',
                ['%date%' => $newDateStart->format('d/m/Y')],
                'availability'
            );
        }

        return null;
    }

    /**
     * Vérifie si les nouvelles dates sont identiques à celles de l'availability originale.
     */
    private function isSameDateAsOriginal(
        Availability $originalAvailability,
        DateTimeImmutable $newDateStart,
        DateTimeImmutable $newDateEnd
    ): bool {
        return $newDateStart == $originalAvailability->getDateStart() &&
            $newDateEnd == $originalAvailability->getDateEnd();
    }
}
