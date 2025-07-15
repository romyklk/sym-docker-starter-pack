<?php

namespace App\Twig\Runtime;

use App\Entity\CategoryFonction;
use App\Entity\Entite;
use App\Manager\Departmentmanager;
use Twig\Extension\RuntimeExtensionInterface;

readonly class CategoryFonctionRuntime implements RuntimeExtensionInterface
{
    public function __construct(private Departmentmanager $departmentmanager)
    {
    }

    public function countMembersByCategoryFonction(CategoryFonction $categoryFonction, Entite $entite): int
    {
        return count($this->departmentmanager->getAllMemberByCategoryFonction($categoryFonction, $entite));
    }
}
