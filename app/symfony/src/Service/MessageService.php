<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;

class MessageService
{
    public const TYPE_SUCCESS = 'success';
    public const TYPE_ERROR = 'error';

    public function __construct(
        protected RequestStack $requestStack,
        private FlashBagInterface $flashBag,
    ) {
        $this->flashBag = $requestStack->getSession()->getFlashBag();
    }

    public function addSuccess(string $message): void
    {
        $this->flashBag->add(self::TYPE_SUCCESS, $message);
    }

    public function addError(string $message): void
    {
        $this->flashBag->add(self::TYPE_ERROR, $message);
    }
}
