<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\CategoryFonctionRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: CategoryFonctionRepository::class)]
class CategoryFonction
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, Fonction>
     */
    #[ORM\OneToMany(targetEntity: Fonction::class, mappedBy: 'category')]
    private Collection $fonctions;

    /**
     * @var Collection<int, LinkRegister>
     */
    #[ORM\OneToMany(targetEntity: LinkRegister::class, mappedBy: 'categoryFonction')]
    private Collection $linkRegisters;

    /**
     * @var Collection<int, Budget>
     */
    #[ORM\OneToMany(targetEntity: Budget::class, mappedBy: 'categoryFonction')]
    private Collection $budgets;

    public function __construct()
    {
        $this->fonctions = new ArrayCollection();
        $this->linkRegisters = new ArrayCollection();
        $this->budgets = new ArrayCollection();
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

    /**
     * @return Collection<int, Fonction>
     */
    public function getFonctions(): Collection
    {
        return $this->fonctions;
    }

    public function addFonction(Fonction $fonction): static
    {
        if (!$this->fonctions->contains($fonction)) {
            $this->fonctions->add($fonction);
            $fonction->setCategory($this);
        }

        return $this;
    }

    public function removeFonction(Fonction $fonction): static
    {
        if ($this->fonctions->removeElement($fonction)) {
            // set the owning side to null (unless already changed)
            if ($fonction->getCategory() === $this) {
                $fonction->setCategory(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, LinkRegister>
     */
    public function getLinkRegisters(): Collection
    {
        return $this->linkRegisters;
    }

    public function addLinkRegister(LinkRegister $linkRegister): static
    {
        if (!$this->linkRegisters->contains($linkRegister)) {
            $this->linkRegisters->add($linkRegister);
            $linkRegister->setCategoryFonction($this);
        }

        return $this;
    }

    public function removeLinkRegister(LinkRegister $linkRegister): static
    {
        if ($this->linkRegisters->removeElement($linkRegister)) {
            // set the owning side to null (unless already changed)
            if ($linkRegister->getCategoryFonction() === $this) {
                $linkRegister->setCategoryFonction(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Budget>
     */
    public function getBudgets(): Collection
    {
        return $this->budgets;
    }

    public function addBudget(Budget $budget): static
    {
        if (!$this->budgets->contains($budget)) {
            $this->budgets->add($budget);
            $budget->setCategoryFonction($this);
        }

        return $this;
    }

    public function removeBudget(Budget $budget): static
    {
        if ($this->budgets->removeElement($budget)) {
            // set the owning side to null (unless already changed)
            if ($budget->getCategoryFonction() === $this) {
                $budget->setCategoryFonction(null);
            }
        }

        return $this;
    }
}
