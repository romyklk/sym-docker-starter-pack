<?php

namespace App\Manager;

use App\Entity\Invite;
use App\Entity\User;
use App\Entity\Worship;
use App\Repository\WorshipRepository;
use App\Service\FlashMessageService;
use App\Service\Worship\DuplicationResult;
use App\Service\Worship\FileDuplicationService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class WorshipManager extends BaseManager
{
    private WorshipRepository $worshipRepository;
    private PaginatorInterface $paginator;
    private Security $security;
    private FileDuplicationService $fileDuplicationService;

    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        WorshipRepository $worshipRepository,
        PaginatorInterface $paginator,
        Security $security,
        FileDuplicationService $fileDuplicationService,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
        $this->worshipRepository = $worshipRepository;
        $this->paginator = $paginator;
        $this->security = $security;
        $this->fileDuplicationService = $fileDuplicationService;
    }

    public function create(Worship $worship): void
    {
        $user = $this->security->getUser();
        if ($user instanceof User) {
            $worship->setCreatedBy($user);
            $worship->setEntity($user->getEntite());
        }

        $this->entityManager->persist($worship);
        $this->entityManager->flush();
        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.create.success');
    }

    public function update(Worship $worship): void
    {
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.update.success');
    }

    public function delete(Worship $worship): void
    {
        $this->entityManager->remove($worship);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'worship.delete.success');
    }

    public function updateParticipants(Worship $worship, ?int $participants, User $user): bool
    {
        if ($worship->getEntity() !== $user->getEntite()) {
            $this->flashMessageService->addFlashMessage(
                FlashMessageService::TYPE_ERROR,
                'app.worship.error.unauthorized'
            );

            return false;
        }

        if (null === $participants || $participants < 1) {
            $this->flashMessageService->addFlashMessage(
                FlashMessageService::TYPE_ERROR,
                'app.worship.error.participants_invalid'
            );

            return false;
        }

        try {
            $worship->setEstimatedMembers($participants);
            $this->entityManager->flush();

            $this->flashMessageService->addFlashMessage(
                FlashMessageService::TYPE_SUCCESS,
                'worship.update.success'
            );

            return true;
        } catch (\Exception $e) {
            $this->flashMessageService->addFlashMessage(
                FlashMessageService::TYPE_ERROR,
                $this->translator->trans('app.worship.error.update_failed', ['%message%' => $e->getMessage()])
            );

            return false;
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getFilteredAndPaginatedWorships(Request $request): array
    {
        try {
            $filters = $this->extractFiltersFromRequest($request);
            list($currentUser, $userEntity) = $this->getUserAndEntity();
            list($sort, $direction) = $this->getSortingParameters($request);

            $queryBuilder = $this->worshipRepository->findFiltered($filters, $currentUser, $userEntity);

            $worships = $this->paginateResults($queryBuilder, $request);

            return [
                'worships' => $worships,
                'currentSort' => $sort,
                'currentDirection' => $direction,
                'filters' => $filters,
            ];
        } catch (\Exception $e) {
            return $this->handleException($e, $request);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function extractFiltersFromRequest(Request $request): array
    {
        $filters = [];

        foreach (['upcoming', 'ongoing', 'past', 'thisMonth'] as $timeFilter) {
            if ($request->query->has($timeFilter)) {
                $filters[$timeFilter] = true;
                break;
            }
        }

        if ($request->query->has('myWorships')) {
            $filters['myWorships'] = true;
        }

        if ($request->query->has('search') && !empty($request->query->get('search'))) {
            $filters['search'] = $request->query->get('search');
        }

        return $filters;
    }

    /**
     * @return array{0: ?User, 1: ?object}
     */
    private function getUserAndEntity(): array
    {
        $currentUser = $this->security->getUser();
        $userEntity = null;

        if ($currentUser instanceof User) {
            $userEntity = $currentUser->getEntite();

            return [$currentUser, $userEntity];
        }

        return [null, null];
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function getSortingParameters(Request $request): array
    {
        $sort = $request->query->get('sort', 'w.createdAt');
        $direction = $request->query->get('direction', 'desc');

        return [$sort, $direction];
    }

    /**
     * @return PaginationInterface<int, Worship>
     */
    private function paginateResults(QueryBuilder $queryBuilder, Request $request)
    {
        return $this->paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            10,
            [
                'defaultSortFieldName' => 'w.createdAt',
                'defaultSortDirection' => 'desc',
                'sortFieldParameterName' => 'sort',
                'sortDirectionParameterName' => 'direction',
            ]
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function handleException(\Exception $exception, Request $request): array
    {
        $this->logAndFlashError($exception);

        return $this->createFallbackWorshipResults($request);
    }

    /**
     * Log l'erreur et ajoute un message flash.
     */
    private function logAndFlashError(\Exception $exception): void
    {
        $this->flashMessageService->addFlashMessage(
            FlashMessageService::TYPE_ERROR,
            $this->translator->trans('app.worship.error.data_retrieval', ['%message%' => $exception->getMessage()])
        );
    }

    /**
     * Crée des résultats de fallback en cas d'erreur.
     *
     * @return array<string, mixed>
     */
    private function createFallbackWorshipResults(Request $request): array
    {
        [$currentUser, $userEntity] = $this->getUserAndEntity();
        $queryBuilder = $this->createFallbackQueryBuilder($currentUser, $userEntity);

        $worships = $this->paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            10
        );

        return [
            'worships' => $worships,
            'currentSort' => 'w.createdAt',
            'currentDirection' => 'desc',
            'filters' => [],
        ];
    }

    private function createFallbackQueryBuilder(?User $currentUser, ?object $userEntity): QueryBuilder
    {
        $queryBuilder = $this->worshipRepository->createQueryBuilder('w');

        if ($currentUser instanceof User && $userEntity) {
            $queryBuilder->andWhere('w.entity = :entity')
                ->setParameter('entity', $userEntity);
        }

        return $queryBuilder;
    }

    /**
     * Duplique un worship sur plusieurs dates.
     *
     * @param array<\DateTime> $selectedDates
     */
    public function duplicateWorship(
        Worship $originalWorship,
        array $selectedDates,
        bool $keepOriginalTimes = true,
        ?\DateTime $newStartTime = null,
        ?\DateTime $newEndTime = null,
        bool $duplicateInvites = true,
        bool $duplicatePhotos = true,
    ): DuplicationResult {
        $duplicationContext = $this->initializeDuplicationContext();

        $this->entityManager->beginTransaction();

        try {
            $this->processDatesForDuplication(
                $originalWorship,
                $selectedDates,
                $keepOriginalTimes,
                $newStartTime,
                $newEndTime,
                $duplicateInvites,
                $duplicatePhotos,
                $duplicationContext
            );

            $this->entityManager->commit();

            return $this->createDuplicationResult($duplicationContext);
        } catch (\Exception $e) {
            $this->entityManager->rollback();

            return $this->createTransactionErrorResult($e);
        }
    }

    /**
     * Initialise le contexte de duplication.
     *
     * @return array<string, mixed>
     */
    private function initializeDuplicationContext(): array
    {
        return [
            'duplicatedWorships' => [],
            'errors' => [],
            'warnings' => [],
            'successCount' => 0,
        ];
    }

    /**
     * Traite toutes les dates pour la duplication.
     *
     * @param array<\DateTime>     $selectedDates
     * @param array<string, mixed> $duplicationContext
     */
    private function processDatesForDuplication(
        Worship $originalWorship,
        array $selectedDates,
        bool $keepOriginalTimes,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime,
        bool $duplicateInvites,
        bool $duplicatePhotos,
        array &$duplicationContext,
    ): void {
        foreach ($selectedDates as $date) {
            $this->processSingleDateDuplication(
                $originalWorship,
                $date,
                $keepOriginalTimes,
                $newStartTime,
                $newEndTime,
                $duplicateInvites,
                $duplicatePhotos,
                $duplicationContext
            );
        }
    }

    /**
     * Traite la duplication pour une seule date.
     *
     * @param array<string, mixed> $duplicationContext
     */
    private function processSingleDateDuplication(
        Worship $originalWorship,
        \DateTime $date,
        bool $keepOriginalTimes,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime,
        bool $duplicateInvites,
        bool $duplicatePhotos,
        array &$duplicationContext,
    ): void {
        try {
            $duplicatedWorship = $this->createWorshipDuplicate(
                $originalWorship,
                $date,
                $keepOriginalTimes,
                $newStartTime,
                $newEndTime
            );

            $this->entityManager->persist($duplicatedWorship);
            $this->entityManager->flush();

            $this->processWorshipExtensions($originalWorship, $duplicatedWorship, $duplicateInvites, $duplicatePhotos, $duplicationContext);

            $duplicationContext['duplicatedWorships'][] = $duplicatedWorship;
            ++$duplicationContext['successCount'];
        } catch (\Exception $e) {
            $this->handleSingleDuplicationError($e, $date, $duplicationContext);
        }
    }

    /**
     * Traite les extensions du worship (invites et photos).
     *
     * @param array<string, mixed> $duplicationContext
     */
    private function processWorshipExtensions(
        Worship $originalWorship,
        Worship $duplicatedWorship,
        bool $duplicateInvites,
        bool $duplicatePhotos,
        array &$duplicationContext,
    ): void {
        // Dupliquer les invites si demandé
        if ($duplicateInvites) {
            $this->duplicateWorshipInvites($originalWorship, $duplicatedWorship);
        }

        // Dupliquer les photos si demandé
        if ($duplicatePhotos) {
            $photoWarnings = $this->duplicateWorshipPhotos($originalWorship, $duplicatedWorship);
            $duplicationContext['warnings'] = array_merge($duplicationContext['warnings'], $photoWarnings);
        }
    }

    /**
     * Gère l'erreur lors de la duplication d'une seule date.
     *
     * @param array<string, mixed> $duplicationContext
     */
    private function handleSingleDuplicationError(\Exception $e, \DateTime $date, array &$duplicationContext): void
    {
        $duplicationContext['errors'][] = $this->translator->trans(
            'worship.duplication.error.single_worship',
            [
                '%date%' => $date->format('d/m/Y'),
                '%error%' => $e->getMessage(),
            ],
            'worship'
        );
    }

    /**
     * Crée le résultat de duplication basé sur le contexte.
     *
     * @param array<string, mixed> $duplicationContext
     */
    private function createDuplicationResult(array $duplicationContext): DuplicationResult
    {
        if ($duplicationContext['successCount'] > 0) {
            return DuplicationResult::createPartial(
                $duplicationContext['successCount'],
                count($duplicationContext['errors']),
                $duplicationContext['duplicatedWorships'],
                $duplicationContext['errors'],
                $duplicationContext['warnings']
            );
        }

        return DuplicationResult::createError($duplicationContext['errors']);
    }

    /**
     * Crée un résultat d'erreur de transaction.
     */
    private function createTransactionErrorResult(\Exception $e): DuplicationResult
    {
        return DuplicationResult::createError([
            $this->translator->trans(
                'worship.duplication.error.transaction_failed',
                ['%error%' => $e->getMessage()],
                'worship'
            ),
        ]);
    }

    /**
     * Crée une copie d'un worship pour une date donnée.
     */
    private function createWorshipDuplicate(
        Worship $original,
        \DateTime $date,
        bool $keepOriginalTimes,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime,
    ): Worship {
        $duplicate = new Worship();

        $this->copyWorshipBasicProperties($original, $duplicate);
        $this->setWorshipDuplicateDates($original, $duplicate, $date, $keepOriginalTimes, $newStartTime, $newEndTime);
        $this->setWorshipOwnership($duplicate);

        return $duplicate;
    }

    /**
     * Copie les propriétés de base d'un worship.
     */
    private function copyWorshipBasicProperties(Worship $original, Worship $duplicate): void
    {
        $duplicate->setName($original->getName());
        $duplicate->setSubtitle($original->getSubtitle());
        $duplicate->setDescription($original->getDescription());
        $duplicate->setTheme($original->getTheme());
        $duplicate->setSubtheme($original->getSubtheme());
        $duplicate->setSpeaker($original->getSpeaker());
        $duplicate->setLeader($original->getLeader());
        $duplicate->setEstimatedMembers($original->getEstimatedMembers());
    }

    /**
     * Définit les dates du worship dupliqué.
     */
    private function setWorshipDuplicateDates(
        Worship $original,
        Worship $duplicate,
        \DateTime $date,
        bool $keepOriginalTimes,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime,
    ): void {
        if ($keepOriginalTimes) {
            $this->applyOriginalTimes($original, $duplicate, $date);
        } else {
            $this->applyCustomTimes($duplicate, $date, $newStartTime, $newEndTime);
        }
    }

    /**
     * Applique les horaires originaux à la nouvelle date.
     */
    private function applyOriginalTimes(Worship $original, Worship $duplicate, \DateTime $date): void
    {
        if ($original->getStartDate()) {
            $startDateTime = clone $date;
            $originalStart = $original->getStartDate();
            $startDateTime->setTime(
                (int) $originalStart->format('H'),
                (int) $originalStart->format('i'),
                (int) $originalStart->format('s')
            );
            $duplicate->setStartDate(\DateTimeImmutable::createFromMutable($startDateTime));

            if ($original->getEndDate()) {
                $endDateTime = clone $date;
                $originalEnd = $original->getEndDate();
                $endDateTime->setTime(
                    (int) $originalEnd->format('H'),
                    (int) $originalEnd->format('i'),
                    (int) $originalEnd->format('s')
                );
                $duplicate->setEndDate(\DateTimeImmutable::createFromMutable($endDateTime));
            }
        }
    }

    /**
     * Applique des horaires personnalisés à la nouvelle date.
     */
    private function applyCustomTimes(
        Worship $duplicate,
        \DateTime $date,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime,
    ): void {
        if ($newStartTime) {
            $startDateTime = clone $date;
            $startDateTime->setTime(
                (int) $newStartTime->format('H'),
                (int) $newStartTime->format('i')
            );
            $duplicate->setStartDate(\DateTimeImmutable::createFromMutable($startDateTime));
        }

        if ($newEndTime) {
            $endDateTime = clone $date;
            $endDateTime->setTime(
                (int) $newEndTime->format('H'),
                (int) $newEndTime->format('i')
            );
            $duplicate->setEndDate(\DateTimeImmutable::createFromMutable($endDateTime));
        }
    }

    /**
     * Définit la propriété et l'entité du worship dupliqué.
     */
    private function setWorshipOwnership(Worship $duplicate): void
    {
        $user = $this->security->getUser();
        if ($user instanceof User) {
            $duplicate->setCreatedBy($user);
            $duplicate->setEntity($user->getEntite());
        }
    }

    /**
     * Duplique les invites d'un worship.
     */
    private function duplicateWorshipInvites(Worship $original, Worship $duplicate): void
    {
        foreach ($original->getInvites() as $originalInvite) {
            $duplicateInvite = new Invite();
            $duplicateInvite->setWorship($duplicate);
            $duplicateInvite->setCreatedBy($originalInvite->getCreatedBy());
            $duplicateInvite->setRole($originalInvite->getRole());

            $this->entityManager->persist($duplicateInvite);
            $duplicate->addInvite($duplicateInvite);
        }
    }

    /**
     * Duplique les photos d'un worship.
     *
     * @return array<string> Warnings
     */
    private function duplicateWorshipPhotos(Worship $original, Worship $duplicate): array
    {
        $warnings = [];

        // Dupliquer speaker_photo
        if ($original->getSpeakerPhoto()) {
            [$newPhotoPath, $photoWarnings] = $this->fileDuplicationService->safeDuplicateFile(
                $original->getSpeakerPhoto(),
                'photo orateur'
            );

            if ($newPhotoPath) {
                $duplicate->setSpeakerPhoto($newPhotoPath);
            }
            $warnings = array_merge($warnings, $photoWarnings);
        }

        // Dupliquer leader_photo
        if ($original->getLeaderPhoto()) {
            [$newPhotoPath, $photoWarnings] = $this->fileDuplicationService->safeDuplicateFile(
                $original->getLeaderPhoto(),
                'photo leader'
            );

            if ($newPhotoPath) {
                $duplicate->setLeaderPhoto($newPhotoPath);
            }
            $warnings = array_merge($warnings, $photoWarnings);
        }

        return $warnings;
    }
}
