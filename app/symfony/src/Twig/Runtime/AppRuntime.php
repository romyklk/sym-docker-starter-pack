<?php

namespace App\Twig\Runtime;

use Twig\Extension\RuntimeExtensionInterface;

class AppRuntime implements RuntimeExtensionInterface
{
    public function __construct()
    {
    }

    public function calculateSubscriptionProgress(): float
    {
        return max(0, min(100, 10));
    }
}
