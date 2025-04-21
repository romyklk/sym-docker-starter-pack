<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\BudgetRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: BudgetRepository::class)]
class Budget
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $amount = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $note = null;

    /**
     * @var Collection<int, Expense>
     */
    #[ORM\OneToMany(targetEntity: Expense::class, mappedBy: 'budget')]
    private Collection $expenses;

    #[ORM\ManyToOne(inversedBy: 'budgets')]
    private ?Entite $entity = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\ManyToOne(inversedBy: 'budgets')]
    private ?User $createdBy = null;

    #[ORM\Column(type: 'boolean')]
    private bool $favorite;

    #[ORM\ManyToOne(inversedBy: 'budgets')]
    private ?CategoryFonction $categoryFonction = null;

    public function __construct()
    {
        $this->expenses = new ArrayCollection();
        $this->favorite = false;
    }

    public function __toString(): string
    {
        return $this->name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;

        return $this;
    }

    /**
     * @return Collection<int, Expense>
     */
    public function getExpenses(): Collection
    {
        return $this->expenses;
    }

    public function addExpense(Expense $expense): static
    {
        if (!$this->expenses->contains($expense)) {
            $this->expenses->add($expense);
            $expense->setBudget($this);
        }

        return $this;
    }

    public function removeExpense(Expense $expense): static
    {
        if ($this->expenses->removeElement($expense)) {
            // set the owning side to null (unless already changed)
            if ($expense->getBudget() === $this) {
                $expense->setBudget(null);
            }
        }

        return $this;
    }

    public function getEntity(): ?Entite
    {
        return $this->entity;
    }

    public function setEntity(?Entite $entity): static
    {
        $this->entity = $entity;

        return $this;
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

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function isFavorite(): bool
    {
        return $this->favorite;
    }

    public function setFavorite(bool $favorite): self
    {
        $this->favorite = $favorite;

        return $this;
    }

    public function getTransactionCount(): int
    {
        return count($this->getExpenses());
    }

    public function getUsagePercentage(float $usedAmount): float
    {
        if ($this->amount <= 0) {
            return 0;
        }

        $percentage = ($usedAmount / $this->amount) * 100;

        return min(100, $percentage);
    }

    public function getCategoryFonction(): ?CategoryFonction
    {
        return $this->categoryFonction;
    }

    public function setCategoryFonction(?CategoryFonction $categoryFonction): static
    {
        $this->categoryFonction = $categoryFonction;

        return $this;
    }
}
