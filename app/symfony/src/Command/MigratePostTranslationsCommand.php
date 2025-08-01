<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\EntityTranslationService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:migrate-post-translations',
    description: 'Migre les posts existants vers le système de traduction'
)]
class MigratePostTranslationsCommand extends Command
{
    public function __construct(
        private EntityTranslationService $translationService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('locale', 'l', InputOption::VALUE_OPTIONAL, 'Locale par défaut pour les données existantes', 'fr')
            ->setHelp('Cette commande migre tous les posts existants vers le système de traduction Gedmo.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $locale = $input->getOption('locale');

        $io->title('Migration des posts vers le système de traduction');

        try {
            $this->translationService->migrateExistingPosts($locale);
            $io->success(sprintf('Migration terminée avec succès ! Locale par défaut: %s', $locale));

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Erreur lors de la migration: '.$e->getMessage());

            return Command::FAILURE;
        }
    }
}
