<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\Translation\CategoryTranslatableService;
use App\Service\Translation\PostTranslatableService;
use App\Service\Translation\TagTranslatableService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:migrate-all-translations',
    description: 'Migre toutes les entités translatables vers le système de traduction'
)]
class MigrateAllTranslationsCommand extends Command
{
    public function __construct(
        private PostTranslatableService $postTranslatableService,
        private CategoryTranslatableService $categoryTranslatableService,
        private TagTranslatableService $tagTranslatableService,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('locale', 'l', InputOption::VALUE_OPTIONAL, 'Locale par défaut pour les données existantes', 'fr')
            ->addOption('entity', null, InputOption::VALUE_OPTIONAL, 'Entité spécifique à migrer (post|category|tag|all)', 'all')
            ->setHelp('Cette commande migre toutes les entités translatables vers le système de traduction Gedmo.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $locale = $input->getOption('locale');
        $entity = $input->getOption('entity');

        $io->title('Migration des entités vers le système de traduction');
        $io->info(sprintf('Locale par défaut: %s', $locale));

        try {
            switch ($entity) {
                case 'post':
                    $this->migratePost($io, $locale);
                    break;
                case 'category':
                    $this->migrateCategory($io, $locale);
                    break;
                case 'tag':
                    $this->migrateTag($io, $locale);
                    break;
                case 'all':
                default:
                    $this->migratePost($io, $locale);
                    $this->migrateCategory($io, $locale);
                    $this->migrateTag($io, $locale);
                    break;
            }

            $io->success('Migration terminée avec succès !');

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error('Erreur lors de la migration: '.$e->getMessage());

            return Command::FAILURE;
        }
    }

    private function migratePost(SymfonyStyle $io, string $locale): void
    {
        $io->section('Migration des Posts...');
        $result = $this->postTranslatableService->migrateExistingPosts($locale);
        $io->text(sprintf('✅ Posts migrés: %d, ignorés: %d', $result['migrated'], $result['skipped']));
    }

    private function migrateCategory(SymfonyStyle $io, string $locale): void
    {
        $io->section('Migration des Categories...');
        $result = $this->categoryTranslatableService->migrateExistingCategories($locale);
        $io->text(sprintf('✅ Categories migrées: %d, ignorées: %d', $result['migrated'], $result['skipped']));
    }

    private function migrateTag(SymfonyStyle $io, string $locale): void
    {
        $io->section('Migration des Tags...');
        $result = $this->tagTranslatableService->migrateExistingTags($locale);
        $io->text(sprintf('✅ Tags migrés: %d, ignorés: %d', $result['migrated'], $result['skipped']));
    }
}
