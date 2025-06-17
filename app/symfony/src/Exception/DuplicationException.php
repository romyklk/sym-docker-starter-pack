<?php

namespace App\Exception;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Exception spécifique aux erreurs de duplication d'availabilities.
 * 
 * Principe OCP : Extensible pour différents types d'erreurs de duplication.
 * Principe SRP : Responsable uniquement des erreurs de duplication.
 */
class DuplicationException extends \Exception
{
    /**
     * @param array<string> $errors
     */
    private function __construct(
        string $message,
        private readonly array $errors = [],
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Crée une exception pour erreurs de validation.
     *
     * @param array<string> $validationErrors
     */
    public static function validationFailed(array $validationErrors, ?TranslatorInterface $translator = null): self
    {
        $message = $translator
            ? $translator->trans('availability.messages.error.validation_failed', [], 'availability')
            : 'Validation failed for duplication data';

        return new self($message, $validationErrors);
    }

    /**
     * Crée une exception pour erreur de génération de récurrence.
     */
    public static function recurrenceGenerationFailed(string $reason, ?TranslatorInterface $translator = null): self
    {
        $message = $translator
            ? $translator->trans('availability.messages.error.recurrence_failed', ['%reason%' => $reason], 'availability')
            : 'Recurrence date generation failed: ' . $reason;

        return new self($message, [$reason]);
    }

    /**
     * Crée une exception pour erreur de duplication métier.
     */
    public static function duplicationFailed(string $reason, ?TranslatorInterface $translator = null): self
    {
        $message = $translator
            ? $translator->trans('availability.messages.error.duplication_failed', ['%message%' => $reason], 'availability')
            : 'Duplication failed: ' . $reason;

        return new self($message, [$reason]);
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
