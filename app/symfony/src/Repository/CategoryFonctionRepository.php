<?php

namespace App\Repository;

use App\Entity\CategoryFonction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CategoryFonction>
 */
class CategoryFonctionRepository extends ServiceEntityRepository
{
    public const ALIAS = 'category_fonction';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategoryFonction::class);
    }
}
