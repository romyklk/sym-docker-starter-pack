<?php

namespace App\Manager;

use App\Entity\User;
use App\Entity\Worship;
use App\Repository\WorshipRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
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

    /**
     * @return array<string, mixed>
     */
    public function getFilteredAndPaginatedWorships(Request $request): array
    {
        try {
            $worships = null;
            $sort = 'w.createdAt';
            $direction = 'desc';
            $filters = [];

            $currentUser = $this->security->getUser();
            $userEntity = null;

            if ($currentUser instanceof User) {
                $userEntity = $currentUser->getEntite();
            }

            $filters = [];

            if ($request->query->has('upcoming')) {
                $filters['upcoming'] = true;
            } elseif ($request->query->has('ongoing')) {
                $filters['ongoing'] = true;
            } elseif ($request->query->has('past')) {
                $filters['past'] = true;
            } elseif ($request->query->has('thisMonth')) {
                $filters['thisMonth'] = true;
            }

            if ($request->query->has('myWorships')) {
                $filters['myWorships'] = true;
            }

            if ($request->query->has('search') && !empty($request->query->get('search'))) {
                $filters['search'] = $request->query->get('search');
            }

            $sort = $request->query->get('sort', 'w.createdAt');
            $direction = $request->query->get('direction', 'desc');

            $user = null;
            if ($currentUser instanceof User) {
                $user = $currentUser;
            }

            $queryBuilder = $this->worshipRepository->findFiltered($filters, $user, $userEntity);

            $worships = $this->paginator->paginate(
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
        } catch (\Exception $e) {
            $this->flashMessageService->addFlashMessage(
                FlashMessageService::TYPE_ERROR,
                'Une erreur est survenue lors de la récupération des données: '.$e->getMessage()
            );

            $currentUser = $this->security->getUser();
            $userEntity = null;

            if ($currentUser instanceof User) {
                $userEntity = $currentUser->getEntite();
            }

            $queryBuilder = $this->worshipRepository->createQueryBuilder('w');

            if ($currentUser instanceof User && $userEntity) {
                $queryBuilder->andWhere('w.entity = :entity')
                    ->setParameter('entity', $userEntity);
            }

            $worships = $this->paginator->paginate(
                $queryBuilder,
                $request->query->getInt('page', 1),
                10
            );

            $sort = 'w.createdAt';
            $direction = 'desc';
            $filters = [];
        }

        return [
            'worships' => $worships,
            'currentSort' => $sort,
            'currentDirection' => $direction,
            'filters' => $filters,
        ];
    }
}
