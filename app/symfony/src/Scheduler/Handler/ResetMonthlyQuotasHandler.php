<?php

namespace App\Scheduler\Handler;

use App\Repository\EntiteDuplicationQuotaRepository;
use App\Scheduler\Message\ResetMonthlyQuotasMessage;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class ResetMonthlyQuotasHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EntiteDuplicationQuotaRepository $quotaRepository,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ResetMonthlyQuotasMessage $message): void
    {
        $monthYear = $message->getMonthYear();

        $this->logger->info('Début de la réinitialisation des quotas mensuels', [
            'month_year' => $monthYear,
        ]);

        try {
            // Récupérer tous les quotas du mois en cours
            $quotas = $this->quotaRepository->findBy(['monthYear' => $monthYear]);

            if (empty($quotas)) {
                $this->logger->info('Aucun quota à réinitialiser pour ce mois', [
                    'month_year' => $monthYear,
                ]);

                return;
            }

            $resetCount = 0;

            foreach ($quotas as $quota) {
                if ($quota->getUsedDuplications() > 0) {
                    $oldValue = $quota->getUsedDuplications();
                    $quota->setUsedDuplications(0);
                    $this->entityManager->persist($quota);
                    ++$resetCount;

                    $this->logger->debug('Quota réinitialisé', [
                        'entite_id' => $quota->getEntite()->getId(),
                        'old_value' => $oldValue,
                        'new_value' => 0,
                        'month_year' => $monthYear,
                    ]);
                }
            }

            if ($resetCount > 0) {
                $this->entityManager->flush();
                $this->logger->info('Quotas réinitialisés avec succès', [
                    'reset_count' => $resetCount,
                    'month_year' => $monthYear,
                ]);
            } else {
                $this->logger->info('Tous les quotas étaient déjà à zéro', [
                    'month_year' => $monthYear,
                ]);
            }
        } catch (\Exception $e) {
            $this->logger->error('Erreur lors de la réinitialisation des quotas', [
                'month_year' => $monthYear,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
