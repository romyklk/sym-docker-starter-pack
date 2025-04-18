<?php

namespace App\Manager;

use App\Entity\Entite;
use App\Entity\Meeting;
use App\Repository\MeetingRepository;
use App\Service\FlashMessageService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class MeetingManager extends BaseManager
{
    public function __construct(
        EntityManagerInterface $entityManager,
        TranslatorInterface $translator,
        FlashMessageService $flashMessageService,
        MessageBusInterface $messageBus,
        public MeetingRepository $meetingRepository,
    ) {
        parent::__construct($entityManager, $flashMessageService, $messageBus, $translator);
    }

    /**
     * @return Meeting[]
     */
    public function getMeeting(Entite $entite): array
    {
        return $this->meetingRepository->getByEntite($entite);
    }

    public function create(Meeting $meeting): void
    {
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.create');
    }

    public function edit(Meeting $meeting): void
    {
        $this->entityManager->persist($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.edit');
    }

    public function delete(Meeting $meeting): void
    {
        $this->entityManager->remove($meeting);
        $this->entityManager->flush();

        $this->flashMessageService->addFlashMessage('success', 'app.meeting.flashMessage.delete');
    }
}
