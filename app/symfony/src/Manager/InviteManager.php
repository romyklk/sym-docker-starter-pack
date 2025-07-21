<?php

namespace App\Manager;

use App\Entity\Invite;
use App\Entity\User;
use App\Message\WorshipInviteMessage;
use App\Repository\InviteRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class InviteManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        TranslatorInterface $translator,
        private readonly Security $security,
        private readonly InviteRepository $inviteRepository,
        private readonly PaginatorInterface $paginator,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    public function create(Invite $invite): void
    {
        $user = $this->security->getUser();
        if ($user instanceof User) {
            $invite->setCreatedBy($user);
        }

        $this->entityManager->persist($invite);
        $this->entityManager->flush();
        $this->messageBus->dispatch(new WorshipInviteMessage($invite));
        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.create.success');
    }

    public function update(Invite $invite): void
    {
        $this->entityManager->flush();
        $this->messageBus->dispatch(new WorshipInviteMessage($invite));

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.update.success');
    }

    public function delete(Invite $invite): void
    {
        $this->entityManager->remove($invite);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_SUCCESS, 'invite.delete.success');
    }

    /**
     * @return array{filters: array<string, mixed>, searchQuery: string}
     */
    private function extractFiltersFromRequest(Request $request): array
    {
        $filters = [];
        $searchQuery = '';

        if ($request->query->has('search')) {
            $searchQuery = $request->query->get('search');
            $filters['search'] = $searchQuery;
        }

        if ($request->query->has('type')) {
            $filters['type'] = $request->query->get('type');
        }

        if ($request->query->has('worship')) {
            $filters['worship'] = $request->query->get('worship');
        }

        return [
            'filters' => $filters,
            'searchQuery' => $searchQuery,
        ];
    }

    /**
     * Pagine les invitations selon les filtres fournis.
     *
     * @param array<string, mixed> $filters
     *
     * @return PaginationInterface<int, Invite>
     */
    private function paginateInvites(int $entityId, array $filters, int $page, int $limit): PaginationInterface
    {
        $queryBuilder = $this->inviteRepository->findByFilters($entityId, $filters);

        return $this->paginator->paginate(
            $queryBuilder,
            $page,
            $limit
        );
    }

    /**
     * @return array{invites: PaginationInterface<int, Invite>, searchQuery: string}
     */
    public function getPaginatedInvitesFromRequest(int $entityId, Request $request, int $limit = 10): array
    {
        $extractedData = $this->extractFiltersFromRequest($request);
        $filters = $extractedData['filters'];
        $searchQuery = $extractedData['searchQuery'];

        $paginatedInvites = $this->paginateInvites(
            $entityId,
            $filters,
            $request->query->getInt('page', 1),
            $limit
        );

        return [
            'invites' => $paginatedInvites,
            'searchQuery' => $searchQuery,
        ];
    }

    public function checkUserAuthenticated(): bool
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_ERROR, 'invite.flashMessage.error');

            return false;
        }

        return true;
    }

    public function checkUserEntityAccess(Invite $invite): bool
    {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_ERROR, 'invite.flashMessage.error');

            return false;
        }

        if ($user->getEntite()->getId() !== $invite->getWorship()->getEntity()->getId()) {
            $this->flashMessageService->addFlashMessage(FlashMessageService::TYPE_ERROR, 'invite.flashMessage.error');

            return false;
        }

        return true;
    }
}
