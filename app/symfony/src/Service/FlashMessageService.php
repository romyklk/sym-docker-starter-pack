<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;

class FlashMessageService
{
    public const TYPE_SUCCESS = 'success';
    public const TYPE_ERROR = 'error';
    public const TYPE_WARNING = 'warning';
    public const TYPE_INFO = 'info';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly TranslatorService $translatorService,
    ) {
    }

    public function addFlashMessage(string $type, string $message): void
    {
        $session = $this->requestStack->getSession();

        if ($session instanceof Session) {
            $this->requestStack->getSession()->getFlashBag()->add($type, $this->translatorService->translate($message));
        }
    }
}
