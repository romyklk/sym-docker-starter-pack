<?php

namespace App\Service\Contribution;

use App\DTO\ContributionFilterDTO;
use App\Entity\Contribution;
use App\Entity\Entite;
use App\Enum\ContributionStatusEnum;
use App\Repository\ContributionRepository;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

/**
 * Service de filtrage et recherche pour les contributions.
 */
final readonly class ContributionFilterService
{
    public function __construct(
        private ContributionRepository $contributionRepository,
        private ContributionCacheService $cacheService,
        private PaginatorInterface $paginator,
    ) {
    }

    /**
     * Récupère les contributions filtrées et paginées avec mise en cache automatique.
     *
     * @return PaginationInterface<int, Contribution>
     */
    public function getFilteredContributions(Entite $church, ContributionFilterDTO $filters): PaginationInterface
    {
        return $this->cacheService->getCachedContributions(
            $church->getId(),
            $filters,
            fn () => $this->executeFilterQuery($church, $filters)
        );
    }

    /**
     * Exécute la requête filtrée sans cache.
     *
     * @return PaginationInterface<int, Contribution>
     */
    public function executeFilterQuery(Entite $church, ContributionFilterDTO $filters): PaginationInterface
    {
        $filterArray = [
            'status' => $filters->status,
            'search' => $filters->search,
            'sort_name' => $filters->sort_name,
            'sort_created' => $filters->sort_created,
            'sort_balance' => $filters->sort_balance,
        ];

        $queryBuilder = $this->contributionRepository->createFilteredQuery($church, $filterArray);

        return $this->paginator->paginate(
            $queryBuilder,
            $filters->page,
            $filters->limit
        );
    }

    /**
     * Récupère les statistiques des contributions pour l'église.
     *
     * @return array<string, int|float>
     */
    public function getContributionStats(Entite $church): array
    {
        return $this->cacheService->getCachedStats(
            $church->getId(),
            fn () => $this->calculateStats($church)
        );
    }

    /**
     * Calcule les statistiques en utilisant le repository.
     *
     * @return array<string, int|float>
     */
    private function calculateStats(Entite $church): array
    {
        $basicStats = $this->contributionRepository->getBasicStats($church);

        // Statistiques par statut
        $activeStats = $this->contributionRepository->getStatsByStatus($church, ContributionStatusEnum::ACTIVE);
        $closedStats = $this->contributionRepository->getStatsByStatus($church, ContributionStatusEnum::CLOSED);

        return [
            'total_contributions' => (int) $basicStats['total_contributions'],
            'active_contributions' => (int) $activeStats['active_contributions'],
            'closed_contributions' => (int) $closedStats['closed_contributions'],
            'total_balance' => (float) ($basicStats['total_balance'] ?? 0),
            'total_active_balance' => (float) ($activeStats['total_active_balance'] ?? 0),
            'total_closed_balance' => (float) ($closedStats['total_closed_balance'] ?? 0),
        ];
    }

    /**
     * Invalide le cache pour une église.
     */
    public function invalidateCache(Entite $church): void
    {
        $this->cacheService->invalidateChurchCache($church->getId());
    }
}
