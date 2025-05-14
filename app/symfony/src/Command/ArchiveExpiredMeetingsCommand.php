<?php

namespace App\Command;

use App\Scheduler\Task\ArchiveExpiredMeetingsTask;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:meetings:archive-expired',
    description: 'Archive automatiquement les réunions dont la date est passée',
)]
class ArchiveExpiredMeetingsCommand extends Command
{
    public function __construct(
        private readonly ArchiveExpiredMeetingsTask $archiveTask,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Archivage des réunions expirées');

        try {
            ($this->archiveTask)();
            $io->success('L\'archivage des réunions expirées a été exécuté avec succès.');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Une erreur est survenue lors de l\'archivage des réunions expirées: '.$e->getMessage());

            return Command::FAILURE;
        }
    }
}
