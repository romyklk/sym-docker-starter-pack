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
     * Récupère les liens d'inscription filtrés selon plusieurs critères.
     *
     * Cette méthode permet de filtrer les liens d'inscription par statut (actif/expiré)
     * et de les trier selon différents critères (date, nombre d'utilisateurs, catégorie).
     *
     * @param User                  $user    curreent user
     * @param array<string, string> $filters Tableau de filtres avec les clés possibles:
     *                                       - 'status': 'all', 'active', 'expired'
     *                                       - 'sort': 'date_asc', 'date_desc', 'users_asc', 'users_desc', 'category_asc', 'category_desc'
     *
     * @return LinkRegister[] Tableau des liens d'inscription correspondant aux critères
     */
    public function findFiltered(User $user, array $filters = []): array
    {
        // Construction de la requête de base avec les jointures nécessaires
        $qb = $this->createQueryBuilder(self::ALIAS)
            ->leftJoin(self::ALIAS.'.user', 'user')
            ->leftJoin('user.entite', 'entite')
            ->leftJoin(self::ALIAS.'.linkRegisterGroups', 'lrg')
            ->leftJoin(self::ALIAS.'.categoryFonction', 'cf')
            ->andWhere('user.entite = :entite')
            ->setParameter('entite', $user->getEntite());

        // Filtrage par statut (actif ou expiré)
        if (!empty($filters['status']) && 'all' !== $filters['status']) {
            $now = new \DateTime();
            if ('active' === $filters['status']) {
                // Liens actifs : date d'expiration dans le futur
                $qb->andWhere(self::ALIAS.'.expireDate > :now')
                    ->setParameter('now', $now);
            } elseif ('expired' === $filters['status']) {
                // Liens expirés : date d'expiration dans le passé ou non définie
                $qb->andWhere(self::ALIAS.'.expireDate <= :now OR '.self::ALIAS.'.expireDate IS NULL')
                    ->setParameter('now', $now);
            }
        }

        // Tri des résultats selon différents critères
        if (!empty($filters['sort'])) {
            // Tri par date d'expiration (croissant ou décroissant)
            if (in_array($filters['sort'], ['date_asc', 'date_desc'])) {
                $direction = ('date_asc' === $filters['sort']) ? 'ASC' : 'DESC';
                $qb->orderBy(self::ALIAS.'.expireDate', $direction);
            }
            // Tri par nombre d'utilisateurs (croissant ou décroissant)
            elseif (in_array($filters['sort'], ['users_asc', 'users_desc'])) {
                $qb->groupBy(self::ALIAS.'.id');
                $qb->addSelect('COUNT(lrg.id) as HIDDEN userCount');
                $direction = ('users_asc' === $filters['sort']) ? 'ASC' : 'DESC';
                $qb->orderBy('userCount', $direction);
            }
            // Tri par nom de catégorie (croissant ou décroissant)
            elseif (in_array($filters['sort'], ['category_asc', 'category_desc'])) {
                $direction = ('category_asc' === $filters['sort']) ? 'ASC' : 'DESC';
                $qb->orderBy('cf.name', $direction);
            }
            // Par défaut : tri par date de création décroissante (du plus récent au plus ancien)
            else {
                $qb->orderBy(self::ALIAS.'.createdAt', 'DESC');
            }
        } else {
            // Si aucun tri spécifié, utiliser le tri par défaut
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
