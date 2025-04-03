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
     * @param User                  $user    L'utilisateur courant
     * @param array<string, string> $filters Les filtres à appliquer (status, sort)
     *
     * @return LinkRegister[]
     */
    public function findFiltered(User $user, array $filters = []): array
    {
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.user', 'user')
            ->leftJoin('user.entite', 'entite')
            ->leftJoin(self::ALIAS.'.linkRegisterGroups', 'lrg')
            ->leftJoin(self::ALIAS.'.categoryFonction', 'cf')
            ->andWhere('user.entite = :entite')
            ->setParameter('entite', $user->getEntite());

        if (!empty($filters['status']) && 'all' !== $filters['status']) {
            $now = new \DateTime();
            if ('active' === $filters['status']) {
                $qb->andWhere(self::ALIAS.'.expireDate > :now')
                    ->setParameter('now', $now);
            } elseif ('expired' === $filters['status']) {
                $qb->andWhere(self::ALIAS.'.expireDate <= :now OR '.self::ALIAS.'.expireDate IS NULL')
                    ->setParameter('now', $now);
            }
        }

        if (!empty($filters['sort']) && in_array($filters['sort'], ['date_asc', 'date_desc'])) {
            $direction = ('date_asc' === $filters['sort']) ? 'ASC' : 'DESC';
            $qb->orderBy(self::ALIAS.'.expireDate', $direction);
        } elseif (!empty($filters['sort']) && in_array($filters['sort'], ['users_asc', 'users_desc'])) {
            $qb->groupBy(self::ALIAS.'.id');
            $qb->addSelect('COUNT(lrg.id) as HIDDEN userCount');
            $direction = ('users_asc' === $filters['sort']) ? 'ASC' : 'DESC';
            $qb->orderBy('userCount', $direction);
        } elseif (!empty($filters['sort']) && in_array($filters['sort'], ['category_asc', 'category_desc'])) {
            $direction = ('category_asc' === $filters['sort']) ? 'ASC' : 'DESC';
            $qb->orderBy('cf.name', $direction);
        } else {
            $qb->orderBy(self::ALIAS.'.createdAt', 'DESC');
        }

        return $qb->getQuery()->getResult();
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
