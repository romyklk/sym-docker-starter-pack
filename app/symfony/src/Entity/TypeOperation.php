<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\TypeOperationRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: TypeOperationRepository::class)]
class TypeOperation
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'typeOperation')]
    private Collection $donations;

    /**
     * @var Collection<int, StorieSolde>
     */
    #[ORM\OneToMany(targetEntity: StorieSolde::class, mappedBy: 'typeOperation')]
    private Collection $storieSoldes;

    public function __construct()
    {
        $this->donations = new ArrayCollection();
        $this->storieSoldes = new ArrayCollection();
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
     * @return Collection<int, Donation>
     */
    public function getDonations(): Collection
    {
        return $this->donations;
    }

    public function addDonation(Donation $donation): static
    {
        if (!$this->donations->contains($donation)) {
            $this->donations->add($donation);
            $donation->setTypeOperation($this);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // set the owning side to null (unless already changed)
            if ($donation->getTypeOperation() === $this) {
                $donation->setTypeOperation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, StorieSolde>
     */
    public function getStorieSoldes(): Collection
    {
        return $this->storieSoldes;
    }

    public function addStorieSolde(StorieSolde $storieSolde): static
    {
        if (!$this->storieSoldes->contains($storieSolde)) {
            $this->storieSoldes->add($storieSolde);
            $storieSolde->setTypeOperation($this);
        }

        return $this;
    }

    public function removeStorieSolde(StorieSolde $storieSolde): static
    {
        if ($this->storieSoldes->removeElement($storieSolde)) {
            // set the owning side to null (unless already changed)
            if ($storieSolde->getTypeOperation() === $this) {
                $storieSolde->setTypeOperation(null);
            }
        }

        return $this;
    }
}
