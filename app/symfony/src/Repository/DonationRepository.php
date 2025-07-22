<?php

namespace App\Repository;

use App\Entity\Donation;
use App\Entity\Entite;
use App\Entity\TypeDonation;
use App\Entity\Worship;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Donation>
 */
class DonationRepository extends ServiceEntityRepository
{
    public const ALIAS = 'donation';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Donation::class);
    }

    /**
     * @return Donation[]
     */
    public function getByWorship(Worship $worship): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->andWhere(self::ALIAS.'.worship = :worship')
            ->setParameter('worship', $worship)
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Donation[]
     */
    public function getByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.worship', 'worship')
            ->leftJoin('worship.entity', 'entite')
            ->andWhere('entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Donation[]
     */
    public function getALLByEntite(Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.worship', 'worship')
            ->leftJoin(self::ALIAS.'.entite', 'entite')
            ->andWhere('entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Donation[]
     */
    public function getByTypeDonation(TypeDonation $typeDonation): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.typeDonation', 'typeDonation')
            ->andWhere('typeDonation.name = :typeDonationName')
            ->setParameter('typeDonationName', $typeDonation->getName())
            ->getQuery()
            ->getResult();
    }
}
