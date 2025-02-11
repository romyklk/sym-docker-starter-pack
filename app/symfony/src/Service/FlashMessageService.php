<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class FlashMessageService
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly TranslatorService $translatorService,
    )
    {}

    public function addFlashMessage(string $type, string $message): void
    {
        $this->requestStack->getSession()->getFlashBag()->add($type, $this->translatorService->translate($message));
    }
}