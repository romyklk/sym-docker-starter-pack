<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Contracts\Translation\TranslatorInterface;

class TranslatorService
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    /**
     * Translate a message using the translator service.
     *
     * @param string               $key        The translation key
     * @param array<string, mixed> $parameters Parameters to replace in the translation
     * @param string|null          $domain     The translation domain (optional)
     * @param string|null          $locale     The locale to use for translation (optional)
     *
     * @return string The translated message
     */
    public function translate(string $key, array $parameters = [], ?string $domain = null, ?string $locale = null): string
    {
        return $this->translator->trans($key, $parameters, $domain, $locale);
    }
}
