<?php

namespace App\Manager;

use App\Entity\Availability;
use App\Entity\Entite;
use App\Entity\User;
use App\Repository\AvailabilityRepository;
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

    /**
     * Constantes pour les limites de sécurité et optimisations.
     */
    private const MAX_DUPLICATIONS_PER_REQUEST = 50;
    private const MAX_FUTURE_MONTHS = 6;
    private const BATCH_SIZE = 20;

    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        private readonly AvailabilityRepository $availabilityRepository,
        private readonly PaginatorInterface $paginator,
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
        // Correction: Utiliser createFilteredQueryBuilder au lieu de createCompleteQueryBuilder
        $queryBuilder = $this->createFilteredQueryBuilder($entite, $filters);

        return $queryBuilder->getQuery()->getResult();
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
        $result = [
            'success' => 0,
            'errors' => [],
        ];

        try {
            // Décoder les dates sélectionnées
            $selectedDates = json_decode($selectedDatesJson, true);
            if (!is_array($selectedDates)) {
                throw new \InvalidArgumentException('Format de dates invalide');
            }

            // Valider les limites de duplication
            $validationErrors = $this->validateDuplicationLimits($selectedDates);
            if (!empty($validationErrors)) {
                $result['errors'] = array_merge($result['errors'], $validationErrors);

                return $result;
            }

            // Obtenir les horaires originaux
            $originalStart = $originalAvailability->getDateStart();
            $originalEnd = $originalAvailability->getDateEnd();

            if (!$originalStart || !$originalEnd) {
                throw new \InvalidArgumentException($this->translator->trans('availability.messages.error.missing_original_dates', [], 'availability'));
            }

            // Préparer les plages de dates
            $dateRanges = $this->prepareDateRanges(
                $selectedDates,
                $originalStart,
                $originalEnd,
                $keepOriginalTimes,
                $newStartTime,
                $newEndTime
            );

            // Vérifier les disponibilités conflictuelles
            $conflictingDates = $this->getConflictingAvailabilities($originalAvailability, $dateRanges);

            // Traiter la duplication par chunks
            $result = $this->processDuplicationInChunks($originalAvailability, $dateRanges, $conflictingDates);
        } catch (\Exception $e) {
            $result['errors'][] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Valide les limites de sécurité pour la duplication.
     *
     * @param array<string> $selectedDates
     *
     * @return array<string> Liste des erreurs de validation
     */
    private function validateDuplicationLimits(array $selectedDates): array
    {
        $errors = [];

        // Limite du nombre de duplications
        if (count($selectedDates) > self::MAX_DUPLICATIONS_PER_REQUEST) {
            $errors[] = $this->translator->trans(
                'availability.messages.error.too_many_duplications',
                ['%max%' => self::MAX_DUPLICATIONS_PER_REQUEST],
                'availability'
            );
        }

        // Vérification des dates trop éloignées
        $maxDate = new \DateTimeImmutable('+'.self::MAX_FUTURE_MONTHS.' months');
        $today = new \DateTimeImmutable('today');

        foreach ($selectedDates as $dateString) {
            try {
                $date = new \DateTimeImmutable($dateString);

                // Vérifier que la date n'est pas dans le passé
                if ($date < $today) {
                    $errors[] = $this->translator->trans(
                        'availability.messages.error.past_date_not_allowed',
                        ['%date%' => $date->format('d/m/Y')],
                        'availability'
                    );
                }

                // Vérifier que la date n'est pas trop loin (max 6 mois)
                if ($date > $maxDate) {
                    $errors[] = $this->translator->trans(
                        'availability.messages.error.future_date_limit',
                        ['%date%' => $date->format('d/m/Y'), '%months%' => self::MAX_FUTURE_MONTHS],
                        'availability'
                    );
                    break; // Arrêter après la première date trop loin
                }
            } catch (\Exception $e) {
                $errors[] = $this->translator->trans(
                    'availability.messages.error.invalid_date_format',
                    ['%date%' => $dateString],
                    'availability'
                );
            }
        }

        return $errors;
    }

    /**
     * Prépare les plages de dates avec les heures calculées.
     *
     * @param array<string> $selectedDates
     *
     * @return array<array{dateString: string, start: \DateTimeImmutable, end: \DateTimeImmutable}>
     */
    private function prepareDateRanges(
        array $selectedDates,
        \DateTimeInterface $originalStart,
        \DateTimeInterface $originalEnd,
        bool $keepOriginalTimes,
        ?\DateTimeInterface $newStartTime = null,
        ?\DateTimeInterface $newEndTime = null,
    ): array {
        $dateRanges = [];

        foreach ($selectedDates as $dateString) {
            try {
                $targetDate = new \DateTimeImmutable($dateString);

                // Calculer les nouvelles dates/heures
                if ($keepOriginalTimes) {
                    $newDateStart = $targetDate->setTime(
                        (int) $originalStart->format('H'),
                        (int) $originalStart->format('i'),
                        (int) $originalStart->format('s')
                    );
                    $newDateEnd = $targetDate->setTime(
                        (int) $originalEnd->format('H'),
                        (int) $originalEnd->format('i'),
                        (int) $originalEnd->format('s')
                    );
                } else {
                    if (!$newStartTime || !$newEndTime) {
                        continue; // Skip cette date si les heures ne sont pas définies
                    }

                    $newDateStart = $targetDate->setTime(
                        (int) $newStartTime->format('H'),
                        (int) $newStartTime->format('i'),
                        0
                    );
                    $newDateEnd = $targetDate->setTime(
                        (int) $newEndTime->format('H'),
                        (int) $newEndTime->format('i'),
                        0
                    );
                }

                $dateRanges[] = [
                    'dateString' => $dateString,
                    'start' => $newDateStart,
                    'end' => $newDateEnd,
                ];
            } catch (\Exception $e) {
                // Log l'erreur mais continue avec les autres dates
                continue;
            }
        }

        return $dateRanges;
    }

    /**
     * Récupère toutes les availabilities conflictuelles en une seule requête (FIX N+1).
     *
     * @param array<array{dateString: string, start: \DateTimeImmutable, end: \DateTimeImmutable}> $dateRanges
     *
     * @return array<string> Liste des dates en conflit
     */
    private function getConflictingAvailabilities(Availability $originalAvailability, array $dateRanges): array
    {
        if (empty($dateRanges)) {
            return [];
        }

        $qb = $this->availabilityRepository->createQueryBuilder('a');

        // Construire les conditions OR pour toutes les dates
        $orConditions = [];
        foreach ($dateRanges as $i => $range) {
            $orConditions[] = $qb->expr()->andX(
                $qb->expr()->eq('a.dateStart', ":start_{$i}"),
                $qb->expr()->eq('a.dateEnd', ":end_{$i}")
            );
            $qb->setParameter("start_{$i}", $range['start']);
            $qb->setParameter("end_{$i}", $range['end']);
        }

        $conflictingAvailabilities = $qb
            ->where($qb->expr()->orX(...$orConditions))
            ->andWhere('a.entite = :entite')
            ->andWhere('a.member = :member')
            ->andWhere('a.id != :originalId')  // EXCLURE l'availability originale
            ->setParameter('entite', $originalAvailability->getEntite())
            ->setParameter('member', $originalAvailability->getMember())
            ->setParameter('originalId', $originalAvailability->getId())
            ->getQuery()
            ->getResult();

        // Extraire les dates en conflit avec une vérification plus robuste
        $conflictingDates = [];
        foreach ($conflictingAvailabilities as $conflicting) {
            foreach ($dateRanges as $range) {
                // Comparaison précise des timestamps
                if (
                    $conflicting->getDateStart()->getTimestamp() === $range['start']->getTimestamp()
                    && $conflicting->getDateEnd()->getTimestamp() === $range['end']->getTimestamp()
                ) {
                    $conflictingDates[] = $range['dateString'];
                    break;
                }
            }
        }

        return $conflictingDates;
    }

    /**
     * Traite la duplication par chunks pour éviter les transactions trop longues.
     *
     * @param array<array{dateString: string, start: \DateTimeImmutable, end: \DateTimeImmutable}> $dateRanges
     * @param array<string>                                                                        $conflictingDates
     *
     * @return array{success: int, errors: string[]}
     */
    private function processDuplicationInChunks(
        Availability $originalAvailability,
        array $dateRanges,
        array $conflictingDates,
    ): array {
        $result = ['success' => 0, 'errors' => []];

        // Ajouter les erreurs pour les dates en conflit
        foreach ($conflictingDates as $conflictDate) {
            $result['errors'][] = $this->translator->trans(
                'availability.messages.error.duplicate_exists',
                ['%date%' => (new \DateTimeImmutable($conflictDate))->format('d/m/Y')],
                'availability'
            );
        }

        // Filtrer les dates valides (sans conflit)
        $validDateRanges = array_filter($dateRanges, function ($range) use ($conflictingDates) {
            return !in_array($range['dateString'], $conflictingDates);
        });

        // Si aucune date valide, retourner le résultat avec les erreurs
        if (empty($validDateRanges)) {
            return $result;
        }

        // Traiter par chunks
        $chunks = array_chunk($validDateRanges, self::BATCH_SIZE);

        foreach ($chunks as $chunk) {
            $this->entityManager->beginTransaction();
            try {
                foreach ($chunk as $range) {
                    // VÉRIFICATION 1 : Empêcher la duplication aux mêmes date/heure que l'originale
                    if (
                        $range['start']->getTimestamp() === $originalAvailability->getDateStart()->getTimestamp()
                        && $range['end']->getTimestamp() === $originalAvailability->getDateEnd()->getTimestamp()
                    ) {
                        $result['errors'][] = $this->translator->trans(
                            'availability.messages.error.same_as_original',
                            ['%date%' => $range['start']->format('d/m/Y à H:i')],
                            'availability'
                        );
                        continue;
                    }

                    // VÉRIFICATION 2 : Vérifier les conflits avec d'autres availabilities
                    $hasConflict = $this->hasConflictingAvailability($originalAvailability, $range['start'], $range['end']);

                    // DEBUG: Log pour comprendre le problème
                    error_log(sprintf(
                        'DEBUG: Vérification conflit pour %s - %s | Original: %s - %s | Conflit: %s',
                        $range['start']->format('Y-m-d H:i:s'),
                        $range['end']->format('Y-m-d H:i:s'),
                        $originalAvailability->getDateStart()->format('Y-m-d H:i:s'),
                        $originalAvailability->getDateEnd()->format('Y-m-d H:i:s'),
                        $hasConflict ? 'OUI' : 'NON'
                    ));

                    if ($hasConflict) {
                        $result['errors'][] = $this->translator->trans(
                            'availability.messages.error.duplicate_exists',
                            ['%date%' => $range['start']->format('d/m/Y')],
                            'availability'
                        );
                        continue;
                    }

                    $newAvailability = $this->cloneAvailability(
                        $originalAvailability,
                        $range['start'],
                        $range['end']
                    );
                    $this->entityManager->persist($newAvailability);
                    ++$result['success'];
                }

                $this->entityManager->flush();
                $this->entityManager->commit();
            } catch (\Exception $e) {
                $this->entityManager->rollback();
                $result['errors'][] = sprintf(
                    'Erreur lors du traitement du chunk: %s',
                    $e->getMessage()
                );
            }
        }

        return $result;
    }

    /**
     * Vérifie s'il existe une availability conflictuelle.
     */
    private function hasConflictingAvailability(
        Availability $originalAvailability,
        \DateTimeImmutable $newDateStart,
        \DateTimeImmutable $newDateEnd,
    ): bool {
        return null !== $this->availabilityRepository->createQueryBuilder('a')
            ->where('a.entite = :entite')
            ->andWhere('a.member = :member')
            ->andWhere('a.dateStart = :dateStart')
            ->andWhere('a.dateEnd = :dateEnd')
            ->andWhere('a.id != :originalId')  // EXCLURE l'availability originale
            ->setParameter('entite', $originalAvailability->getEntite())
            ->setParameter('member', $originalAvailability->getMember())
            ->setParameter('dateStart', $newDateStart)
            ->setParameter('dateEnd', $newDateEnd)
            ->setParameter('originalId', $originalAvailability->getId())
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Clone une availability avec de nouvelles dates.
     */
    private function cloneAvailability(
        Availability $original,
        \DateTimeImmutable $newDateStart,
        \DateTimeImmutable $newDateEnd,
    ): Availability {
        $clone = new Availability();

        // Copier tous les champs sauf les dates
        $clone->setName($original->getName());
        $clone->setColor($original->getColor());
        $clone->setMaxMeeting($original->getMaxMeeting());
        $clone->setDescription($original->getDescription());
        $clone->setEntite($original->getEntite());
        $clone->setCreatedBy($original->getCreatedBy());
        $clone->setMember($original->getMember());

        // Définir les nouvelles dates
        $clone->setDateStart($newDateStart);
        $clone->setDateEnd($newDateEnd);

        return $clone;
    }
}
