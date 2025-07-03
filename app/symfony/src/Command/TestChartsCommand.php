<?php

namespace App\Command;

use App\Service\Chart\DashboardChartDataProvider;
use App\Repository\UserRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:test-charts',
    description: 'Test les données des graphiques du dashboard'
)]
class TestChartsCommand extends Command
{
    public function __construct(
        private readonly DashboardChartDataProvider $chartProvider,
        private readonly UserRepository $userRepository
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('=== TEST DES DONNÉES GRAPHIQUES ===');

        // Récupérer le premier utilisateur avec une entité
        $user = $this->userRepository->createQueryBuilder('u')
            ->where('u.entite IS NOT NULL')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$user) {
            $output->writeln('<error>Aucun utilisateur trouvé avec une entité</error>');
            return Command::FAILURE;
        }

        $output->writeln(sprintf('Utilisateur: %s (Entité ID: %d)', $user->getEmail(), $user->getEntite()->getId()));

        // Test des années disponibles
        $availableYears = $this->chartProvider->getAvailableYears($user);
        $output->writeln('Années disponibles: ' . implode(', ', $availableYears));

        // Test des données budgets
        $budgetData = $this->chartProvider->getMonthlyBudgetData($user);
        $output->writeln('Données budget:');
        $output->writeln('  Labels: ' . implode(', ', $budgetData['labels']));
        $output->writeln('  Data: ' . implode(', ', $budgetData['data']));

        // Test des données donations
        $donationData = $this->chartProvider->getMonthlyDonationData($user);
        $output->writeln('Données donations:');
        $output->writeln('  Labels: ' . implode(', ', $donationData['labels']));
        $output->writeln('  Data: ' . implode(', ', $donationData['data']));

        // Test des données analytics
        $analyticsData = $this->chartProvider->getAnalyticsData($user);
        $output->writeln('Données analytics:');
        $output->writeln('  Labels: ' . implode(', ', $analyticsData['labels']));
        $output->writeln('  Data: ' . implode(', ', $analyticsData['data']));

        return Command::SUCCESS;
    }
}
