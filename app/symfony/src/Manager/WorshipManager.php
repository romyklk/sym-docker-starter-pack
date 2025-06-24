<?php

namespace App\Manager;

use App\Entity\User;
use App\Entity\Worship;
use App\Entity\Invite;
use App\Repository\WorshipRepository;
use App\Service\FlashMessageService;
use App\Service\Worship\DuplicationResult;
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
    private string $projectDir;

    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        WorshipRepository $worshipRepository,
        PaginatorInterface $paginator,
        Security $security,
        string $projectDir
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
        $this->worshipRepository = $worshipRepository;
        $this->paginator = $paginator;
        $this->security = $security;
        $this->projectDir = $projectDir;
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
        $this->flashMessageService->addFlashMessage(
            FlashMessageService::TYPE_ERROR,
            $this->translator->trans('app.worship.error.data_retrieval', ['%message%' => $exception->getMessage()])
        );

        list($currentUser, $userEntity) = $this->getUserAndEntity();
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
        bool $duplicatePhotos = true
    ): DuplicationResult {
        $duplicatedWorships = [];
        $errors = [];
        $warnings = [];
        $successCount = 0;

        $this->entityManager->beginTransaction();

        try {
            foreach ($selectedDates as $date) {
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

                    // Dupliquer les invites si demandé
                    if ($duplicateInvites) {
                        $this->duplicateWorshipInvites($originalWorship, $duplicatedWorship);
                    }

                    // Dupliquer les photos si demandé
                    if ($duplicatePhotos) {
                        error_log("DEBUG: duplicatePhotos=true, appel de duplicateWorshipPhotos");
                        $photoWarnings = $this->duplicateWorshipPhotos($originalWorship, $duplicatedWorship);
                        $warnings = array_merge($warnings, $photoWarnings);
                    } else {
                        error_log("DEBUG: duplicatePhotos=false, pas de duplication des photos");
                    }

                    $duplicatedWorships[] = $duplicatedWorship;
                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = $this->translator->trans(
                        'worship.duplication.error.single_worship',
                        [
                            '%date%' => $date->format('d/m/Y'),
                            '%error%' => $e->getMessage()
                        ],
                        'worship'
                    );
                }
            }

            $this->entityManager->commit();

            if ($successCount > 0) {
                return DuplicationResult::createPartial(
                    $successCount,
                    count($errors),
                    $duplicatedWorships,
                    $errors,
                    $warnings
                );
            }

            return DuplicationResult::createError($errors);
        } catch (\Exception $e) {
            $this->entityManager->rollback();
            return DuplicationResult::createError([
                $this->translator->trans(
                    'worship.duplication.error.transaction_failed',
                    ['%error%' => $e->getMessage()],
                    'worship'
                )
            ]);
        }
    }

    /**
     * Crée une copie d'un worship pour une date donnée.
     */
    private function createWorshipDuplicate(
        Worship $original,
        \DateTime $date,
        bool $keepOriginalTimes,
        ?\DateTime $newStartTime,
        ?\DateTime $newEndTime
    ): Worship {
        $duplicate = new Worship();

        // Copier les propriétés de base
        $duplicate->setName($original->getName()); // Supprimer le suffixe (Copie)
        $duplicate->setSubtitle($original->getSubtitle());
        $duplicate->setDescription($original->getDescription());
        $duplicate->setTheme($original->getTheme());
        $duplicate->setSubtheme($original->getSubtheme());
        $duplicate->setSpeaker($original->getSpeaker());
        $duplicate->setLeader($original->getLeader());
        $duplicate->setEstimatedMembers($original->getEstimatedMembers());

        // Définir les dates
        if ($keepOriginalTimes && $original->getStartDate()) {
            $startDateTime = clone $date;
            $originalStart = $original->getStartDate();
            $startDateTime->setTime(
                (int)$originalStart->format('H'),
                (int)$originalStart->format('i'),
                (int)$originalStart->format('s')
            );
            $duplicate->setStartDate(\DateTimeImmutable::createFromMutable($startDateTime));

            if ($original->getEndDate()) {
                $endDateTime = clone $date;
                $originalEnd = $original->getEndDate();
                $endDateTime->setTime(
                    (int)$originalEnd->format('H'),
                    (int)$originalEnd->format('i'),
                    (int)$originalEnd->format('s')
                );
                $duplicate->setEndDate(\DateTimeImmutable::createFromMutable($endDateTime));
            }
        } else {
            if ($newStartTime) {
                $startDateTime = clone $date;
                $startDateTime->setTime(
                    (int)$newStartTime->format('H'),
                    (int)$newStartTime->format('i')
                );
                $duplicate->setStartDate(\DateTimeImmutable::createFromMutable($startDateTime));
            }

            if ($newEndTime) {
                $endDateTime = clone $date;
                $endDateTime->setTime(
                    (int)$newEndTime->format('H'),
                    (int)$newEndTime->format('i')
                );
                $duplicate->setEndDate(\DateTimeImmutable::createFromMutable($endDateTime));
            }
        }

        // Définir l'utilisateur et l'entité
        $user = $this->security->getUser();
        if ($user instanceof User) {
            $duplicate->setCreatedBy($user);
            $duplicate->setEntity($user->getEntite());
        }

        return $duplicate;
    }

    /**
     * Duplique les invites d'un worship.
     */
    private function duplicateWorshipInvites(Worship $original, Worship $duplicate): void
    {
        foreach ($original->getInvites() as $originalInvite) {
            $duplicateInvite = new Invite();
            $duplicateInvite->setWorship($duplicate);
            $duplicateInvite->setUser($originalInvite->getUser());
            $duplicateInvite->setStatus($originalInvite->getStatus());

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

        // Debug temporaire
        error_log("DEBUG: Début de duplicateWorshipPhotos");
        error_log("DEBUG: Speaker photo: " . ($original->getSpeakerPhoto() ?? 'null'));
        error_log("DEBUG: Leader photo: " . ($original->getLeaderPhoto() ?? 'null'));

        // Dupliquer speaker_photo
        if ($original->getSpeakerPhoto()) {
            try {
                error_log("DEBUG: Tentative de duplication speaker photo: " . $original->getSpeakerPhoto());
                $newPhotoPath = $this->duplicateFile($original->getSpeakerPhoto());
                $duplicate->setSpeakerPhoto($newPhotoPath);
                error_log("DEBUG: Speaker photo dupliquée avec succès: " . $newPhotoPath);
            } catch (\Exception $e) {
                error_log("DEBUG: Erreur duplication speaker photo: " . $e->getMessage());
                $warnings[] = $this->translator->trans(
                    'worship.duplication.warning.photo_failed',
                    ['%type%' => 'photo orateur'],
                    'worship'
                );
            }
        }

        // Dupliquer leader_photo
        if ($original->getLeaderPhoto()) {
            try {
                error_log("DEBUG: Tentative de duplication leader photo: " . $original->getLeaderPhoto());
                $newPhotoPath = $this->duplicateFile($original->getLeaderPhoto());
                $duplicate->setLeaderPhoto($newPhotoPath);
                error_log("DEBUG: Leader photo dupliquée avec succès: " . $newPhotoPath);
            } catch (\Exception $e) {
                error_log("DEBUG: Erreur duplication leader photo: " . $e->getMessage());
                $warnings[] = $this->translator->trans(
                    'worship.duplication.warning.photo_failed',
                    ['%type%' => 'photo leader'],
                    'worship'
                );
            }
        }

        error_log("DEBUG: Fin de duplicateWorshipPhotos, warnings: " . json_encode($warnings));
        return $warnings;
    }

    /**
     * Duplique un fichier physique.
     */    private function duplicateFile(string $originalPath): string
    {
        // Construire le chemin complet vers le fichier original
        $uploadsDir = $this->projectDir . '/public/uploads/worship';
        $fullOriginalPath = $uploadsDir . '/' . $originalPath;

        error_log("DEBUG duplicateFile: originalPath = " . $originalPath);
        error_log("DEBUG duplicateFile: uploadsDir = " . $uploadsDir);
        error_log("DEBUG duplicateFile: fullOriginalPath = " . $fullOriginalPath);

        // Vérifier que le fichier original existe
        if (!file_exists($fullOriginalPath)) {
            error_log("DEBUG duplicateFile: Fichier original non trouvé: " . $fullOriginalPath);
            throw new \Exception('Fichier original non trouvé: ' . $fullOriginalPath);
        }

        // Générer un nouveau nom de fichier unique
        $pathInfo = pathinfo($originalPath);
        $newFileName = $pathInfo['filename'] . '_' . uniqid() . '.' . $pathInfo['extension'];
        $fullNewPath = $uploadsDir . '/' . $newFileName;

        error_log("DEBUG duplicateFile: newFileName = " . $newFileName);
        error_log("DEBUG duplicateFile: fullNewPath = " . $fullNewPath);

        // Copier le fichier
        if (copy($fullOriginalPath, $fullNewPath)) {
            error_log("DEBUG duplicateFile: Copie réussie");
            return $newFileName; // Retourner seulement le nom du fichier, pas le chemin complet
        }

        error_log("DEBUG duplicateFile: Échec de la copie");
        throw new \Exception('Impossible de copier le fichier de ' . $fullOriginalPath . ' vers ' . $fullNewPath);
    }
}
