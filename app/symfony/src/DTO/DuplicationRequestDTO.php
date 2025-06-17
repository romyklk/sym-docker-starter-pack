<?php

namespace App\DTO;

use App\Enum\SelectModeEnum;
use App\Enum\RecurrenceTypeEnum;

/**
 * Data Transfer Object pour les données de duplication.
 * 
 * Principe SRP : Responsable uniquement du transport des données.
 * Principe Immutability : Les données ne peuvent pas être modifiées après création.
 */
readonly class DuplicationRequestDTO
{
    /**
     * @param SelectionMode               $selectionMode
     * @param string                       $selectedDates
     * @param string|null                  $recurrenceType
     * @param int|null                     $recurrenceDay
     * @param \DateTimeInterface|null      $recurrenceStartDate
     * @param \DateTimeInterface|null      $recurrenceEndDate
     * @param bool                         $keepOriginalTimes
     * @param \DateTimeInterface|null      $newStartTime
     * @param \DateTimeInterface|null      $newEndTime
     */
    public function __construct(
        public SelectModeEnum $selectionMode,
        public string $selectedDates,
        public ?RecurrenceTypeEnum $recurrenceType = null,
        public ?int $recurrenceDay = null,
        public ?\DateTimeInterface $recurrenceStartDate = null,
        public ?\DateTimeInterface $recurrenceEndDate = null,
        public bool $keepOriginalTimes = true,
        public ?\DateTimeInterface $newStartTime = null,
        public ?\DateTimeInterface $newEndTime = null
    ) {}

    /**
     * Crée un DTO à partir des données de formulaire.
     *
     * @param array<string, mixed> $formData
     */
    public static function fromFormData(array $formData): self
    {
        return new self(
            SelectModeEnum::fromString($formData['selectionMode'] ?? null),
            $formData['selectedDates'] ?? '[]',
            RecurrenceTypeEnum::fromString($formData['recurrenceType'] ?? null),
            $formData['recurrenceDay'] ?? null,
            $formData['recurrenceStartDate'] ?? null,
            $formData['recurrenceEndDate'] ?? null,
            $formData['keepOriginalTimes'] ?? true,
            $formData['newStartTime'] ?? null,
            $formData['newEndTime'] ?? null
        );
    }

    /**
     * Convertit le DTO en array pour compatibilité avec l'ancien code.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'selectionMode' => $this->selectionMode->value,
            'selectedDates' => $this->selectedDates,
            'recurrenceType' => $this->recurrenceType?->value,
            'recurrenceDay' => $this->recurrenceDay,
            'recurrenceStartDate' => $this->recurrenceStartDate,
            'recurrenceEndDate' => $this->recurrenceEndDate,
            'keepOriginalTimes' => $this->keepOriginalTimes,
            'newStartTime' => $this->newStartTime,
            'newEndTime' => $this->newEndTime,
        ];
    }

    public function isManualMode(): bool
    {
        return $this->selectionMode === SelectModeEnum::MANUAL;
    }

    public function isRecurrenceMode(): bool
    {
        return $this->selectionMode === SelectModeEnum::RECURRENCE;
    }
}
