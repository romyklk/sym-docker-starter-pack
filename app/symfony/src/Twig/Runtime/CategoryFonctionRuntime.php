<?php

namespace App\Twig\Runtime;

use App\Entity\CategoryFonction;
use App\Manager\Departmentmanager;
use Twig\Extension\RuntimeExtensionInterface;

class CategoryFonctionRuntime implements RuntimeExtensionInterface
{
    public function __construct(private readonly Departmentmanager $departmentmanager)
    {
    }

    public function countMembersByCategoryFonction(CategoryFonction $categoryFonction): int
    {
        return count($this->departmentmanager->getAllMemberByCategoryFonction($categoryFonction));
    }
}
