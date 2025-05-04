<?php

namespace App\Twig\Extension;

use App\Twig\Runtime\AppRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('filter_name', [AppRuntime::class, 'doSomething']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('function_name', [AppRuntime::class, 'doSomething']),
            new TwigFunction('greeting', [AppRuntime::class, 'getGreeting']),
        ];
    }
}
