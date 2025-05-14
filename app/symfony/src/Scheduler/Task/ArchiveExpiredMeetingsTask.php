<?php

namespace App\Scheduler\Task;

use App\Enum\MeetingStatusEnum;
use App\Repository\MeetingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCronTask('0 2 * * *')] // Exécuter tous les jours à 2h du matin
class ArchiveExpiredMeetingsTask
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MeetingRepository $meetingRepository,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function __invoke(): void
    {
        $this->logger->info('Début de l\'archivage automatique des réunions expirées');

        // Récupérer toutes les réunions qui ne sont pas déjà archivées ou annulées
        $meetings = $this->meetingRepository->findNonArchivedExpiredMeetings();

        if (0 === count($meetings)) {
            $this->logger->info('Aucune réunion à archiver.');

            return;
        }

        $this->logger->info(sprintf('Nombre de réunions à archiver : %d', count($meetings)));

        $archivedCount = 0;

        foreach ($meetings as $meeting) {
            // Vérifier si toutes les disponibilités associées sont expirées
            if ($this->meetingRepository->isMeetingExpired($meeting)) {
                $meeting->setStatus(MeetingStatusEnum::ARCHIVED);
                $this->entityManager->persist($meeting);
                ++$archivedCount;
            }
        }

        $this->entityManager->flush();

        $this->logger->info(sprintf('%d réunions ont été archivées avec succès.', $archivedCount));
    }
}
