<?php

namespace App\Manager;

use App\Entity\User;
use App\Entity\Worship;
use App\Repository\WorshipRepository;
use App\Service\FlashMessageService;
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

    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        WorshipRepository $worshipRepository,
        PaginatorInterface $paginator,
        Security $security,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
        $this->worshipRepository = $worshipRepository;
        $this->paginator = $paginator;
        $this->security = $security;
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
}
