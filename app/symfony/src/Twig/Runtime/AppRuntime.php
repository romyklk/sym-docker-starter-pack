<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AppRuntime implements RuntimeExtensionInterface
{
    public function __construct(private TranslatorInterface $translator)
    {
    }

    public function calculateSubscriptionProgress(): float
    {
        return max(0, min(100, 10));
    }

    public function getGreeting(): string
    {
        $hour = (new \DateTime())->format('H');

         return ($hour >= 18) ? 'evening' : 'morning';
    }
}
