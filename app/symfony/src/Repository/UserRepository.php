<?php

namespace App\Repository;

use App\Entity\Availability;
use App\Entity\CategoryFonction;
use App\Entity\Entite;
use App\Entity\GroupMemberList;
use App\Entity\Meeting;
use App\Entity\User;
use App\Enum\RoleEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public const ALIAS = 'user';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Trouve un utilisateur par son email.
     */
    public function findOneByEmail(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

    /**
     * Vérifie si un email existe déjà en base de données.
     */
    public function emailExists(string $email): bool
    {
        return null !== $this->findOneByEmail($email);
    }

    /**
     * @param mixed      $entiteId ID
     * @param int|string $groupId  Group ID
     *
     * @return QueryBuilder
     */
    public function findByEntiteNotInGroupQueryBuilder($entiteId, int|string $groupId)
    {
        return $this->createQueryBuilder('u')
            ->leftJoin(GroupMemberList::class, 'gml', 'WITH', 'gml.member = u.id AND gml.groupe = :groupId')
            ->where('u.entite = :entite')
            ->andWhere('gml.id IS NULL')
            ->setParameter('entite', $entiteId)
            ->setParameter('groupId', $groupId)
            ->orderBy('u.lastName', 'ASC');
    }

    /**
     * @return User[]
     */
    public function getAllMemberByCategoryFonction(CategoryFonction $categoryFonction, Entite $entite): array
    {
        return $this->createQueryBuilder(self::ALIAS)
            ->select(self::ALIAS)
            ->leftJoin(self::ALIAS.'.fonction', 'fonction')
            ->leftJoin(self::ALIAS.'.entite', 'entite')
            ->leftJoin('fonction.category', 'categoryFonction')
            ->andWhere('categoryFonction.id = :categoryFonction')
            ->andWhere('entite.id = :entite')
            ->setParameter('categoryFonction', $categoryFonction->getId())
            ->setParameter('entite', $entite->getId())
            ->getQuery()
            ->getResult();
    }

    /**
     * @param mixed  $entite    The entity
     * @param string $sortBy    Sort field
     * @param string $direction Sort direction
     */
    public function findByEntiteSorted($entite, string $sortBy = 'createdAt', string $direction = 'DESC'): Query
    {
        $allowedSortFields = [
            'createdAt' => 'u.createdAt',
            'lastName' => 'u.lastName',
            'firstName' => 'u.firstName',
            'fonction' => 'u.fonction',
            'city' => 'u.city',
            'enabled' => 'u.enabled',
        ];

        $allowedDirections = ['ASC', 'DESC'];

        if (!isset($allowedSortFields[$sortBy])) {
            $sortBy = 'createdAt';
        }

        if (!in_array(strtoupper($direction), $allowedDirections)) {
            $direction = 'DESC';
        }

        return $this->createQueryBuilder('u')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy($allowedSortFields[$sortBy], $direction)
            ->getQuery();
    }

    /**
     * @param mixed $entite The entity
     */
    public function findByEntite($entite): Query
    {
        return $this->createQueryBuilder('u')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->orderBy('u.createdAt', 'DESC')
            ->getQuery();
    }

    public function countByEntite(Entite $entite): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)')
            ->where('u.entite = :entite')
            ->setParameter('entite', $entite)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Recherche des membres par mot-clé.
     *
     * @param mixed  $entite    The entity
     * @param string $keyword   Le terme de recherche
     * @param string $sortBy    Sort field
     * @param string $direction Sort direction
     */
    public function searchByKeyword($entite, string $keyword, string $sortBy = 'createdAt', string $direction = 'DESC'): Query
    {
        $allowedSortFields = [
            'createdAt' => 'u.createdAt',
            'lastName' => 'u.lastName',
            'firstName' => 'u.firstName',
            'fonction' => 'u.fonction',
            'city' => 'u.city',
            'enabled' => 'u.enabled',
        ];

        $allowedDirections = ['ASC', 'DESC'];

        if (!isset($allowedSortFields[$sortBy])) {
            $sortBy = 'createdAt';
        }

        if (!in_array(strtoupper($direction), $allowedDirections)) {
            $direction = 'DESC';
        }

        $queryBuilder = $this->createQueryBuilder('u')
            ->leftJoin('u.fonction', 'f')
            ->where('u.entite = :entite')
            ->andWhere('(
                u.lastName LIKE :keyword OR 
                u.firstName LIKE :keyword OR 
                u.email LIKE :keyword OR 
                f.name LIKE :keyword OR 
                u.city LIKE :keyword OR
                u.address LIKE :keyword OR
                u.phone LIKE :keyword
            )')
            ->setParameter('entite', $entite)
            ->setParameter('keyword', '%'.$keyword.'%')
            ->orderBy($allowedSortFields[$sortBy], $direction);

        return $queryBuilder->getQuery();
    }

    /* availability & meeting */

    /**
     * Récupère toutes les disponibilités pour l'entité du membre connecté.
     */
    public function findAvailabilitiesForUserEntite(User $user): Query
    {
        return $this->getEntityManager()->createQueryBuilder()
            ->select('a')
            ->from(Availability::class, 'a')
            ->where('a.entite = :entite')
            ->setParameter('entite', $user->getEntite())
            ->orderBy('a.dateStart', 'ASC')
            ->getQuery();
    }

    /**
     * Compte le nombre d'événements à venir à partir d'aujourd'hui pour l'entité d'un utilisateur.
     */
    public function countUpcomingEventsForUserEntite(User $user): int
    {
        if (!$user->getEntite()) {
            return 0;
        }

        $today = new \DateTimeImmutable('today');

        $queryBuilder = $this->getEntityManager()->createQueryBuilder();
        $queryBuilder->select('COUNT(a.id)')
            ->from(Availability::class, 'a')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart >= :today')
            ->setParameter('entite', $user->getEntite())
            ->setParameter('today', $today);

        return (int) $queryBuilder->getQuery()->getSingleScalarResult();
    }

    /**
     * Récupère la liste des événements à venir pour le mois en cours pour l'entité d'un utilisateur.
     *
     * @return array<int, Availability>
     */
    public function findUpcomingEventsForCurrentMonth(User $user): array
    {
        if (!$user->getEntite()) {
            return [];
        }

        $today = new \DateTimeImmutable('today');
        $endOfMonth = new \DateTimeImmutable('last day of this month');
        $endOfMonth = $endOfMonth->setTime(23, 59, 59);

        $queryBuilder = $this->getEntityManager()->createQueryBuilder();
        $queryBuilder->select('a')
            ->from(Availability::class, 'a')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart >= :today')
            ->andWhere('a.dateStart <= :endOfMonth')
            ->setParameter('entite', $user->getEntite())
            ->setParameter('today', $today)
            ->setParameter('endOfMonth', $endOfMonth)
            ->orderBy('a.dateStart', 'ASC');

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Récupère les disponibilités futures pour l'entité du membre connecté.
     * Exclut les disponibilités qui ont des meetings confirmés.
     */
    public function findFutureAvailabilitiesForUserEntite(User $user): Query
    {
        $now = new \DateTimeImmutable('now');

        return $this->getEntityManager()->createQueryBuilder()
            ->select('a')
            ->from(Availability::class, 'a')
            ->leftJoin(Meeting::class, 'm', 'WITH', 'a MEMBER OF m.availabilities AND m.status = :confirmedStatus')
            ->where('a.entite = :entite')
            ->andWhere('a.dateStart >= :now')
            ->andWhere('m.id IS NULL')
            ->setParameter('entite', $user->getEntite())
            ->setParameter('now', $now)
            ->setParameter('confirmedStatus', 'confirmed')
            ->orderBy('a.dateStart', 'ASC')
            ->getQuery();
    }

    /**
     * Récupère les utilisateurs avec le rôle admin pour une entité avec Eager Loading.
     *
     * @param Entite $entite L'entité concernée
     * @param int    $limit  Le nombre maximum d'admins à récupérer
     *
     * @return array<int, User> Les utilisateurs admin
     */
    public function findAdminUsersForEntity(Entite $entite, int $limit = 4): array
    {
        return $this->createQueryBuilder('u')
            ->select('u', 'f', 'e') // Eager Loading
            ->leftJoin('u.fonction', 'f')
            ->leftJoin('u.entite', 'e')
            ->where('u.entite = :entite')
            ->andWhere('u.role = :adminRole')
            ->andWhere('u.enabled = :enabled')
            ->setParameter('entite', $entite)
            ->setParameter('adminRole', RoleEnum::ROLE_ADMIN)
            ->setParameter('enabled', true)
            ->orderBy('u.createdAt', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
