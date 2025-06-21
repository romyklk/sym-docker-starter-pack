<?php

namespace App\Repository;

use App\Entity\EntiteDuplicationQuota;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EntiteDuplicationQuota>
 */
class EntiteDuplicationQuotaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EntiteDuplicationQuota::class);
    }

    /**
     * Trouve le quota pour une entité et un mois donné.
     */
    public function findByEntiteAndMonthYear(int $entiteId, string $monthYear): ?EntiteDuplicationQuota
    {
        return $this->createQueryBuilder('edq')
            ->andWhere('edq.entite = :entiteId')
            ->andWhere('edq.monthYear = :monthYear')
            ->setParameter('entiteId', $entiteId)
            ->setParameter('monthYear', $monthYear)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Récupère l'historique des quotas pour une entité.
     *
     * @return EntiteDuplicationQuota[]
     */
    public function findHistoryByEntite(int $entiteId, int $limit = 12): array
    {
        return $this->createQueryBuilder('edq')
            ->andWhere('edq.entite = :entiteId')
            ->setParameter('entiteId', $entiteId)
            ->orderBy('edq.monthYear', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les entités qui ont épuisé leur quota pour le mois courant.
     *
     * @return array<int, mixed>
     */
    public function findEntitiesWithExhaustedQuota(string $monthYear): array
    {
        return $this->createQueryBuilder('edq')
            ->select('edq.entite')
            ->andWhere('edq.monthYear = :monthYear')
            ->andWhere('edq.usedDuplications >= edq.maxDuplications')
            ->setParameter('monthYear', $monthYear)
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return EntiteDuplicationQuota[] Returns an array of EntiteDuplicationQuota objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?EntiteDuplicationQuota
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
