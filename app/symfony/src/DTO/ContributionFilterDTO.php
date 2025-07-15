<?php

namespace App\DTO;

use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * DTO pour les filtres de contribution.
 */
final readonly class ContributionFilterDTO
{
    public function __construct(
        #[MapQueryParameter]
        #[Assert\Choice(choices: ['active', 'closed', ''], message: 'Statut invalide')]
        public ?string $status = 'active', // 'active' par défaut

        #[MapQueryParameter]
        #[Assert\Choice(choices: ['asc', 'desc', ''], message: 'Tri par nom invalide')]
        public ?string $sort_name = '',

        #[MapQueryParameter]
        #[Assert\Choice(choices: ['asc', 'desc', ''], message: 'Tri par date invalide')]
        public ?string $sort_created = '',

        #[MapQueryParameter]
        #[Assert\Choice(choices: ['asc', 'desc', ''], message: 'Tri par montant invalide')]
        public ?string $sort_balance = '',

        #[MapQueryParameter]
        #[Assert\Length(max: 255)]
        public ?string $search = '',

        #[MapQueryParameter]
        #[Assert\Positive]
        public int $page = 1,

        #[MapQueryParameter]
        #[Assert\Range(min: 10, max: 100)]
        public int $limit = 20,
    ) {
    }

    /**
     * Vérifie si des filtres sont actifs.
     */
    public function hasFilters(): bool
    {
        return !empty($this->status)
            || !empty($this->sort_name)
            || !empty($this->sort_created)
            || !empty($this->sort_balance)
            || !empty($this->search);
    }

    /**
     * Retourne un tableau des filtres actifs pour le cache key.
     *
     * @return array<string, string>
     */
    public function getActiveFilters(): array
    {
        $filters = [];

        if (!empty($this->status)) {
            $filters['status'] = $this->status;
        }
        if (!empty($this->sort_name)) {
            $filters['sort_name'] = $this->sort_name;
        }
        if (!empty($this->sort_created)) {
            $filters['sort_created'] = $this->sort_created;
        }
        if (!empty($this->sort_balance)) {
            $filters['sort_balance'] = $this->sort_balance;
        }
        if (!empty($this->search)) {
            $filters['search'] = $this->search;
        }

        return $filters;
    }

    /**
     * Génère une clé de cache unique basée sur les filtres.
     */
    public function getCacheKey(int $churchId): string
    {
        $filterHash = md5(serialize($this->getActiveFilters()));

        return sprintf('contributions_church_%d_filters_%s_page_%d', $churchId, $filterHash, $this->page);
    }

    /**
     * Retourne les paramètres pour KnpPaginator.
     *
     * @return array<string, int>
     */
    public function getPaginationParams(): array
    {
        return [
            'page' => $this->page,
            'limit' => $this->limit,
        ];
    }
}
