<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\EntiteDuplicationQuotaRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: EntiteDuplicationQuotaRepository::class)]
#[ORM\UniqueConstraint(name: 'entite_month_unique', columns: ['entite_id', 'month_year'])]
class EntiteDuplicationQuota
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'duplicationQuotas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Entite $entite = null;

    #[ORM\Column(length: 7)]
    private ?string $monthYear = null;

    #[ORM\Column]
    private int $usedDuplications = 0;

    #[ORM\Column]
    private ?int $maxDuplications = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntite(): ?Entite
    {
        return $this->entite;
    }

    public function setEntite(?Entite $entite): static
    {
        $this->entite = $entite;

        return $this;
    }

    public function getMonthYear(): ?string
    {
        return $this->monthYear;
    }

    public function setMonthYear(string $monthYear): static
    {
        $this->monthYear = $monthYear;

        return $this;
    }

    public function getUsedDuplications(): ?int
    {
        return $this->usedDuplications;
    }

    public function setUsedDuplications(int $usedDuplications): static
    {
        $this->usedDuplications = $usedDuplications;

        return $this;
    }

    public function getMaxDuplications(): ?int
    {
        return $this->maxDuplications;
    }

    public function setMaxDuplications(int $maxDuplications): static
    {
        $this->maxDuplications = $maxDuplications;

        return $this;
    }

    public function getRemainingDuplications(): int
    {
        return max(0, $this->maxDuplications - $this->usedDuplications);
    }

    public function canDuplicate(int $requestedCount = 1): bool
    {
        return $this->getRemainingDuplications() >= $requestedCount;
    }

    public function addUsedDuplications(int $count): static
    {
        $this->usedDuplications += $count;

        return $this;
    }

    public function isQuotaExhausted(): bool
    {
        return 0 === $this->getRemainingDuplications();
    }
}
