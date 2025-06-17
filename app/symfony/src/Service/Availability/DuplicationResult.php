<?php

namespace App\Service\Availability;

/**
 * Valeur-objet représentant le résultat d'une duplication.
 * 
 * Principe Value Object : Immutable et représente une valeur métier.
 */
readonly class DuplicationResult
{
    /**
     * @param array<string> $validationErrors
     * @param int $successCount
     * @param array<string> $errors
     */
    private function __construct(
        private array $validationErrors,
        private int $successCount,
        private array $errors
    ) {}

    /**
     * Crée un résultat à partir d'erreurs de validation.
     *
     * @param array<string> $validationErrors
     */
    public static function createFromValidationErrors(array $validationErrors): self
    {
        return new self($validationErrors, 0, []);
    }

    /**
     * Crée un résultat à partir du résultat du manager.
     *
     * @param array{success: int, errors: string[]} $managerResult
     */
    public static function createFromManagerResult(array $managerResult): self
    {
        return new self([], $managerResult['success'], $managerResult['errors']);
    }

    /**
     * Crée un résultat d'erreur générale.
     *
     * @param array<string> $errors
     */
    public static function createError(array $errors): self
    {
        return new self([], 0, $errors);
    }

    /**
     * @return array<string>
     */
    public function getValidationErrors(): array
    {
        return $this->validationErrors;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasValidationErrors(): bool
    {
        return !empty($this->validationErrors);
    }

    public function isSuccessful(): bool
    {
        return $this->successCount > 0;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
}
