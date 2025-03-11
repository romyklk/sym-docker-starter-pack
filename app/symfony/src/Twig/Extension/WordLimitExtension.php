<?php

namespace App\Twig\Extension;

use App\Twig\Runtime\WordLimitRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class WordLimitExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('word_limit', [WordLimitRuntime::class, 'limitWords']),
        ];
    }
}
