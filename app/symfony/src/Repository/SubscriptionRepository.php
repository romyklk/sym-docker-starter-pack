<?php

namespace App\Repository;

use App\Entity\Subscription;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Subscription>
 */
class SubscriptionRepository extends ServiceEntityRepository
{
    public const ALIAS = 'subscription';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subscription::class);
    }

    /**
     * @return Subscription[]
     */
    public function getSubscriptionByUser(User $user): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS)
            ->andWhere(self::ALIAS.'.user = :user')
            ->setParameter('user', $user)
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
