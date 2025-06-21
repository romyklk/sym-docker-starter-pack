<?php

namespace App\Command;

use App\Repository\EntiteDuplicationQuotaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:reset-monthly-quotas',
    description: 'Remet à zéro tous les quotas de duplication au début de chaque mois (commande pour cron)'
)]
class ResetMonthlyQuotasCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EntiteDuplicationQuotaRepository $quotaRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setHelp('Cette commande remet à zéro les quotas de duplication utilisés pour tous les utilisateurs. Elle doit être exécutée le 1er de chaque mois via un cron job.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $currentMonthYear = (new \DateTimeImmutable())->format('Y-m');

        $io->title('Réinitialisation des quotas mensuels');
        $io->text("Mois en cours : {$currentMonthYear}");

        try {
            // Récupérer tous les quotas du mois en cours
            $quotas = $this->quotaRepository->findBy(['monthYear' => $currentMonthYear]);

            if (empty($quotas)) {
                $io->success('Aucun quota à réinitialiser pour ce mois.');

                return Command::SUCCESS;
            }

            $resetCount = 0;

            foreach ($quotas as $quota) {
                if ($quota->getUsedDuplications() > 0) {
                    $oldValue = $quota->getUsedDuplications();
                    $quota->setUsedDuplications(0);
                    $this->entityManager->persist($quota);
                    ++$resetCount;

                    $io->text("Quota réinitialisé pour l'entité {$quota->getEntite()->getId()} : {$oldValue} → 0");
                }
            }

            if ($resetCount > 0) {
                $this->entityManager->flush();
                $io->success("✅ {$resetCount} quota(s) ont été réinitialisés avec succès.");
            } else {
                $io->success('Tous les quotas étaient déjà à zéro.');
            }

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $io->error("Erreur lors de la réinitialisation des quotas : {$e->getMessage()}");

            return Command::FAILURE;
        }
    }
}
