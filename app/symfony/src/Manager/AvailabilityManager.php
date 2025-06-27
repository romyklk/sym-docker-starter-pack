<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\User;
use App\Repository\AvailabilityRepository;
use App\Service\Availability\AvailabilityDuplicationService;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class AvailabilityManager extends BaseManager
{
    /**
     * Champs disponibles pour le tri.
     */
    private const SORTABLE_FIELDS = [
        'name' => 'a.name',
        'dateStart' => 'a.dateStart',
        'dateEnd' => 'a.dateEnd',
        'maxMeeting' => 'a.maxMeeting',
        'created' => 'a.createdAt',
    ];

    /**
     * Options de tri et filtrage par défaut.
     */
    private const DEFAULT_SORT_FIELD = 'dateStart';
    private const DEFAULT_SORT_DIRECTION = 'desc';

    /**
     * Statuts disponibles pour le filtrage.
     */
    private const STATUS_FILTERS = [
        'all' => 'availability.state.all',
        'active' => 'availability.state.active',
        'upcoming' => 'availability.state.upcoming',
        'past' => 'availability.state.past',
    ];

    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly AvailabilityRepository $availabilityRepository,
        private readonly PaginatorInterface $paginator,
        private readonly AvailabilityDuplicationService $duplicationService,
    ) {
        parent::__construct(
            $entityManager,
            $flashMessageService,
            $messageBus,
            $translator
        );
    }

    /**
     * Récupère les disponibilités paginées.
     *
     * @param int                  $page    Numéro de la page
     * @param int                  $limit   Nombre d'éléments par page
     * @param Entite|null          $entite  Entité à filtrer
     * @param array<string, mixed> $filters Filtres à appliquer
     *
     * @return PaginationInterface<int, Availability> Liste paginée des disponibilités
     */
    public function getPaginatedAvailabilities(int $page, int $limit, ?Entite $entite = null, array $filters = []): PaginationInterface
    {
        // Obtenir le QueryBuilder avec les filtres appliqués mais SANS le tri
        $queryBuilder = $this->createFilteredQueryBuilder($entite, $filters);

        // Valider le champ de tri
        $sortField = isset(self::SORTABLE_FIELDS[$filters['sort']])
            ? self::SORTABLE_FIELDS[$filters['sort']]
            : self::SORTABLE_FIELDS[self::DEFAULT_SORT_FIELD];

        // Ajouter les joins nécessaires pour le tri
        if ('member' === $filters['sort'] && !$this->hasJoin($queryBuilder, 'a', 'm')) {
            $queryBuilder->leftJoin('a.member', 'm');
        }

        // Créer une mapping bidirectionnel entre noms de champs et noms de champs SQL
        $sortFieldWhitelist = [];
        foreach (self::SORTABLE_FIELDS as $field => $sqlField) {
            $sortFieldWhitelist[$field] = $sqlField;
        }

        // Paginer les résultats en laissant KnpPaginator gérer le tri
        return $this->paginator->paginate(
            $queryBuilder,
            $page,
            $limit,
            [
                'defaultSortFieldName' => $sortField,
                'defaultSortDirection' => strtoupper($filters['direction']),
                'sortFieldWhitelist' => $sortFieldWhitelist,
            ]
        );
    }

    /**
     * Extrait les filtres de la requête HTTP.
     *
     * @param Request $request Requête HTTP
     *
     * @return array<string, mixed> Tableau des filtres extraits
     */
    public function extractFiltersFromRequest(Request $request): array
    {
        // Récupérer le paramètre search
        $search = $request->query->get('search');

        // Récupérer le paramètre filterBy
        $filterBy = $request->query->get('filterBy', '');

        // Valeurs par défaut pour sort et direction
        $sort = $request->query->get('sort', self::DEFAULT_SORT_FIELD);
        $direction = $request->query->get('direction', self::DEFAULT_SORT_DIRECTION);

        // Si filterBy est défini, extraire le champ de tri et la direction
        if (!empty($filterBy)) {
            $parts = explode('_', $filterBy);
            if (2 === count($parts)) {
                // Vérifier que le champ est valide
                if (isset(self::SORTABLE_FIELDS[$parts[0]])) {
                    $sort = $parts[0];
                }

                // Vérifier que la direction est valide
                if (in_array($parts[1], ['asc', 'desc'])) {
                    $direction = $parts[1];
                }
            }
        }

        return [
            'search' => $search,
            'status' => $request->query->get('status', 'all'),
            'dateFrom' => $request->query->get('dateFrom'),
            'dateTo' => $request->query->get('dateTo'),
            'filterBy' => $filterBy,
            'sort' => $sort,
            'direction' => $direction,
        ];
    }

    /**
     * Crée un QueryBuilder filtré pour les disponibilités.
     *
     * @param Entite|null          $entite  Entité à filtrer
     * @param array<string, mixed> $filters Filtres à appliquer
     *
     * @return QueryBuilder QueryBuilder configuré avec les filtres
     */
    public function createFilteredQueryBuilder(?Entite $entite = null, array $filters = []): QueryBuilder
    {
        // Utiliser le QueryBuilder de recherche si un terme de recherche est fourni
        if (!empty($filters['search'])) {
            $queryBuilder = $this->availabilityRepository->createSearchQueryBuilder($filters['search'], $entite);
        } else {
            $queryBuilder = $this->availabilityRepository->createQueryBuilder('a');
            if ($entite) {
                $queryBuilder->andWhere('a.entite = :entite')
                    ->setParameter('entite', $entite);
            }
        }

        // Appliquer le filtre de statut
        if (!empty($filters['status']) && 'all' !== $filters['status']) {
            $now = new \DateTimeImmutable();

            switch ($filters['status']) {
                case 'active':
                    // Disponibilités actives (en cours)
                    $queryBuilder->andWhere('a.dateStart <= :now AND a.dateEnd >= :now')
                        ->setParameter('now', $now);
                    break;

                case 'upcoming':
                    // Disponibilités à venir
                    $queryBuilder->andWhere('a.dateStart > :now')
                        ->setParameter('now', $now);
                    break;

                case 'past':
                    // Disponibilités passées
                    $queryBuilder->andWhere('a.dateEnd < :now')
                        ->setParameter('now', $now);
                    break;
            }
        }

        // Appliquer le filtre de réunion
        if (!empty($filters['meeting'])) {
            $queryBuilder->andWhere('a.meeting = :meetingId')
                ->setParameter('meetingId', $filters['meeting']);
        }

        // Appliquer les filtres de date
        if (!empty($filters['dateFrom'])) {
            try {
                $startDate = new \DateTimeImmutable($filters['dateFrom']);
                $queryBuilder->andWhere('a.dateStart >= :dateFrom')
                    ->setParameter('dateFrom', $startDate->setTime(0, 0, 0));
            } catch (\Exception $e) {
                // Si la date n'est pas valide, on ignore ce filtre
            }
        }

        if (!empty($filters['dateTo'])) {
            try {
                $endDate = new \DateTimeImmutable($filters['dateTo']);
                $queryBuilder->andWhere('a.dateStart <= :dateTo')
                    ->setParameter('dateTo', $endDate->setTime(23, 59, 59));
            } catch (\Exception $e) {
                // Si la date n'est pas valide, on ignore ce filtre
            }
        }

        return $queryBuilder;
    }

    /**
     * Vérifie si un join existe déjà dans le QueryBuilder.
     */
    private function hasJoin(QueryBuilder $queryBuilder, string $rootAlias, string $joinAlias): bool
    {
        $joins = $queryBuilder->getDQLPart('join');

        if (!isset($joins[$rootAlias])) {
            return false;
        }

        foreach ($joins[$rootAlias] as $join) {
            if ($join->getAlias() === $joinAlias) {
                return true;
            }
        }

        return false;
    }

    /**
     * Crée une map des paramètres de requête pour la pagination et le filtrage.
     *
     * @param Request $request Requête HTTP
     *
     * @return array<string, mixed> Map des paramètres
     */
    public function createQueryParametersMap(Request $request): array
    {
        // Extraire tous les filtres de la requête
        $filters = $this->extractFiltersFromRequest($request);
        $filters['page'] = $request->query->getInt('page', 1);

        // Filtrer les valeurs null ou vides
        return array_filter($filters, function ($value) {
            return null !== $value && '' !== $value;
        });
    }

    /**
     * Récupère la liste des statuts de filtre disponibles.
     *
     * @return array<string, string> Liste des statuts
     */
    public function getAvailableStatusFilters(): array
    {
        return self::STATUS_FILTERS;
    }

    /**
     * Récupère la liste des champs triables.
     *
     * @return array<string, string> Liste des champs triables
     */
    public function getSortableFields(): array
    {
        return self::SORTABLE_FIELDS;
    }

    /**
     * Récupère les disponibilités selon les filtres.
     *
     * @param Entite|null          $entite  Entité à filtrer
     * @param array<string, mixed> $filters Filtres à appliquer
     *
     * @return array<int, Availability> Liste des disponibilités
     */
    public function getAvailabilities(?Entite $entite = null, array $filters = []): array
    {
        return $this->availabilityRepository->findByFiltersArray($entite, $filters);
    }

    /**
     * Récupère les disponibilités associées à une réunion.
     *
     * @param int $meetingId ID de la réunion
     *
     * @return array<int, Availability> Liste des disponibilités
     */
    public function getByMeeting(int $meetingId): array
    {
        return $this->availabilityRepository->findBy(['meeting' => $meetingId], ['dateStart' => 'ASC']);
    }

    public function create(Availability $availability): void
    {
        $availability->setMaxMeeting(1);
        $this->entityManager->persist($availability);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.availability.flashMessage.create');
    }

    public function update(Availability $availability): void
    {
        $this->entityManager->persist($availability);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.availability.flashMessage.edit');
    }

    public function delete(Availability $availability): void
    {
        $this->entityManager->remove($availability);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.availability.flashMessage.delete');
    }

    /**
     * @return Availability[]
     */
    public function getUserAvailabilities(User $user): array
    {
        return $this->availabilityRepository->findBy(['member' => $user], ['dateStart' => 'ASC']);
    }

    /**
     * Duplique une availability sur plusieurs dates sélectionnées.
     *
     * @param Availability            $originalAvailability L'availability à dupliquer
     * @param string                  $selectedDatesJson    JSON des dates sélectionnées
     * @param bool                    $keepOriginalTimes    Garder les horaires originaux
     * @param \DateTimeInterface|null $newStartTime         Nouvelle heure de début
     * @param \DateTimeInterface|null $newEndTime           Nouvelle heure de fin
     *
     * @return array{success: int, errors: string[]} Résultat de la duplication avec succès et erreurs
     */
    public function duplicateAvailability(
        Availability $originalAvailability,
        string $selectedDatesJson,
        bool $keepOriginalTimes = true,
        ?\DateTimeInterface $newStartTime = null,
        ?\DateTimeInterface $newEndTime = null,
    ): array {
        return $this->duplicationService->duplicate(
            $originalAvailability,
            $selectedDatesJson,
            $keepOriginalTimes,
            $newStartTime,
            $newEndTime
        );
    }
}
