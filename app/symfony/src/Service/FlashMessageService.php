<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;

class FlashMessageService
{
    public const string TYPE_SUCCESS = 'success';
    public const string TYPE_ERROR = 'error';
    public const string TYPE_WARNING = 'warning';
    public const string TYPE_INFO = 'info';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly TranslatorService $translatorService,
    ) {
    }

    /**
     * Adds a flash message to the session.
     *
     * @param string               $type       The type of the flash message (e.g., 'success', 'error', 'warning', 'info').
     * @param string               $message    the message to be displayed
     * @param array<string, mixed> $parameters parameters to replace in the message
     * @param string|null          $domain     the translation domain (optional)
     * @param string|null          $locale     the locale to use for translation (optional)
     */
    public function addFlashMessage(string $type, string $message, array $parameters = [], ?string $domain = null, ?string $locale = null): void
    {
        /** @var Session $session */
        $session = $this->requestStack->getSession();
        $session->getFlashBag()->add($type, $this->translatorService->translate($message, $parameters, $domain, $locale));
    }
}
