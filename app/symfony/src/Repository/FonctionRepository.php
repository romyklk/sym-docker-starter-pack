<?php

namespace App\Repository;

use App\Entity\CategoryFonction;
use App\Entity\Fonction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fonction>
 */
class FonctionRepository extends ServiceEntityRepository
{
    public const ALIAS = 'fonction';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fonction::class);
    }

    /**
     * @return Fonction[]
     */
    public function findByCategory(?CategoryFonction $categoryFonction = null): array
    {
        if (null === $categoryFonction) {
            return $this->findBy([], ['name' => 'ASC']);
        }

        return $this->findBy(['category' => $categoryFonction], ['name' => 'ASC']);
    }
}
