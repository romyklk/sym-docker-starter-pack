<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\ContributionStatusEnum;
use App\Repository\ContributionRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: ContributionRepository::class)]
class Contribution
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 0, nullable: true)]
    private ?string $balance = '0';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $color = null;

    #[ORM\Column(type: Types::STRING, enumType: ContributionStatusEnum::class)]
    private ContributionStatusEnum $status = ContributionStatusEnum::ACTIVE;

    #[ORM\ManyToOne(inversedBy: 'contributions')]
    private ?User $createdBy = null;

    /**
     * @var Collection<int, ContributionTransaction>
     */
    #[ORM\OneToMany(
        targetEntity: ContributionTransaction::class,
        mappedBy: 'contribution',
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    private Collection $contributionTransactions;

    #[ORM\ManyToOne(inversedBy: 'contributions')]
    private ?Entite $church = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 0, nullable: true)]
    private ?string $targetBalance = null;

    public function __construct()
    {
        $this->contributionTransactions = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getBalance(): ?string
    {
        return $this->balance;
    }

    public function setBalance(?string $balance): static
    {
        $this->balance = $balance;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getStatus(): ContributionStatusEnum
    {
        return $this->status;
    }

    public function setStatus(ContributionStatusEnum $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function isActive(): bool
    {
        return ContributionStatusEnum::ACTIVE === $this->status;
    }

    public function isClosed(): bool
    {
        return ContributionStatusEnum::CLOSED === $this->status;
    }

    public function close(): static
    {
        $this->status = ContributionStatusEnum::CLOSED;

        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    /**
     * @return Collection<int, ContributionTransaction>
     */
    public function getContributionTransactions(): Collection
    {
        return $this->contributionTransactions;
    }

    public function addContributionTransaction(ContributionTransaction $contributionTransaction): static
    {
        if (!$this->contributionTransactions->contains($contributionTransaction)) {
            $this->contributionTransactions->add($contributionTransaction);
            $contributionTransaction->setContribution($this);
        }

        return $this;
    }

    public function removeContributionTransaction(ContributionTransaction $contributionTransaction): static
    {
        if ($this->contributionTransactions->removeElement($contributionTransaction)) {
            // set the owning side to null (unless already changed)
            if ($contributionTransaction->getContribution() === $this) {
                $contributionTransaction->setContribution(null);
            }
        }

        return $this;
    }

    public function getChurch(): ?Entite
    {
        return $this->church;
    }

    public function setChurch(?Entite $church): static
    {
        $this->church = $church;

        return $this;
    }

    public function getTargetBalance(): ?string
    {
        return $this->targetBalance;
    }

    public function setTargetBalance(?string $targetBalance): static
    {
        $this->targetBalance = $targetBalance;

        return $this;
    }

    /**
     * Vérifie si on peut ajouter des transactions à cette contribution.
     */
    public function canAddTransactions(): bool
    {
        return $this->isActive();
    }

    /**
     * Vérifie si on peut modifier des transactions de cette contribution.
     */
    public function canModifyTransactions(): bool
    {
        return $this->isActive();
    }
}
