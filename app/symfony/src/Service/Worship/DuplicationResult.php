<?php

namespace App\Service\Worship;

use App\Entity\Worship;

/**
 * Résultat d'une opération de duplication de worship.
 */
class DuplicationResult
{
    private bool $successful;
    private int $successCount = 0;
    private int $failureCount = 0;
    /** @var array<string> */
    private array $errors = [];
    /** @var array<string> */
    private array $warnings = [];
    /** @var array<Worship> */
    private array $duplicatedWorships = [];

    /**
     * @param array<string>  $errors
     * @param array<string>  $warnings
     * @param array<Worship> $duplicatedWorships
     */
    private function __construct(
        bool $successful,
        int $successCount = 0,
        int $failureCount = 0,
        array $errors = [],
        array $warnings = [],
        array $duplicatedWorships = [],
    ) {
        $this->successful = $successful;
        $this->successCount = $successCount;
        $this->failureCount = $failureCount;
        $this->errors = $errors;
        $this->warnings = $warnings;
        $this->duplicatedWorships = $duplicatedWorships;
    }

    /**
     * @param array<Worship> $duplicatedWorships
     * @param array<string>  $warnings
     */
    public static function createSuccess(
        int $successCount,
        array $duplicatedWorships = [],
        array $warnings = [],
    ): self {
        return new self(
            successful: true,
            successCount: $successCount,
            duplicatedWorships: $duplicatedWorships,
            warnings: $warnings
        );
    }

    /**
     * @param array<string> $errors
     */
    public static function createError(array $errors): self
    {
        return new self(
            successful: false,
            errors: $errors
        );
    }

    /**
     * @param array<string> $validationErrors
     */
    public static function createFromValidationErrors(array $validationErrors): self
    {
        return self::createError($validationErrors);
    }

    /**
     * @param array<Worship> $duplicatedWorships
     * @param array<string>  $errors
     * @param array<string>  $warnings
     */
    public static function createPartial(
        int $successCount,
        int $failureCount,
        array $duplicatedWorships = [],
        array $errors = [],
        array $warnings = [],
    ): self {
        return new self(
            successful: $successCount > 0,
            successCount: $successCount,
            failureCount: $failureCount,
            errors: $errors,
            warnings: $warnings,
            duplicatedWorships: $duplicatedWorships
        );
    }

    public static function createFromManagerResult(mixed $result): self
    {
        // Si le résultat du manager est déjà un DuplicationResult
        if ($result instanceof self) {
            return $result;
        }

        // Sinon, créer un résultat basique de succès
        return self::createSuccess(1, [], []);
    }

    public function isSuccessful(): bool
    {
        return $this->successful;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getFailureCount(): int
    {
        return $this->failureCount;
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @return array<string>
     */
    public function getWarnings(): array
    {
        return $this->warnings;
    }

    /**
     * @return array<Worship>
     */
    public function getDuplicatedWorships(): array
    {
        return $this->duplicatedWorships;
    }

    public function hasWarnings(): bool
    {
        return !empty($this->warnings);
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getTotalCount(): int
    {
        return $this->successCount + $this->failureCount;
    }
}
