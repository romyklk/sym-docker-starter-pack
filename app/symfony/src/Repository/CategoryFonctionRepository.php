<?php

namespace App\Repository;

use App\Entity\CategoryFonction;
use App\Entity\User;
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

    /**
     * @return CategoryFonction[]
     */
    public function getAllCategoryFonction(User $user): array
    {
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS)
            ->orderBy(self::ALIAS.'.name', 'ASC')
            ->leftJoin(self::ALIAS.'.fonctions', 'fonction');

        if (!in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            $qb
                ->andWhere(':fonction MEMBER OF '.self::ALIAS.'.fonctions')
                ->setParameter('fonction', $user->getFonction());
        }

        return $qb->getQuery()->getResult();
    }
}
