<?php

namespace App\Twig\Extension;

use App\Twig\Runtime\CategoryFonctionRuntime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class CategoryFonctionExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('count_members_by_category_fonction', [CategoryFonctionRuntime::class, 'countMembersByCategoryFonction']),
        ];
    }
}
