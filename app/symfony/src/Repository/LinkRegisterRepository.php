<?php

namespace App\Repository;

use App\Entity\LinkRegister;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LinkRegister>
 */
class LinkRegisterRepository extends ServiceEntityRepository
{
    public const ALIAS = 'link_register';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkRegister::class);
    }

    /**
     * @return LinkRegister[]
     */
    public function listByOrganization(User $user): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.user', 'user')
            ->leftJoin('user.entite', 'entite')
            ->andWhere('user.entite = :entite')
            ->setParameter('entite', $user->getEntite())
            ->orderBy(self::ALIAS.'.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array<array{firstName: string, lastName: string}>
     */
    public function findMembersForToken(string $token): array
    {
        return $this->createQueryBuilder('lr')
            ->select('DISTINCT m.firstName, m.lastName')
            ->leftJoin('lr.linkRegisterGroups', 'lrg')
            ->leftJoin('lrg.member', 'm')
            ->where('lr.token = :token')
            ->andWhere('m.id IS NOT NULL')
            ->setParameter('token', $token)
            ->getQuery()
            ->getResult();
    }
}
