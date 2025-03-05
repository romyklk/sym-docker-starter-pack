<?php

namespace App\Repository;

use App\Entity\TypeDonation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TypeDonation>
 */
class TypeDonationRepository extends ServiceEntityRepository
{
    public const ALIAS = 'typeDonation';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TypeDonation::class);
    }
}
