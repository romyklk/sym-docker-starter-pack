<?php

namespace App\MessageHandler;

use App\Message\ArchiveExpiredMeetingsMessage;
use App\Scheduler\Task\ArchiveExpiredMeetingsTask;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Gestionnaire pour le message d'archivage des réunions expirées.
 */
#[AsMessageHandler]
class ArchiveExpiredMeetingsMessageHandler
{
    public function __construct(
        private readonly ArchiveExpiredMeetingsTask $archiveTask,
    ) {
    }

    public function __invoke(ArchiveExpiredMeetingsMessage $message): void
    {
        ($this->archiveTask)();
    }
}
