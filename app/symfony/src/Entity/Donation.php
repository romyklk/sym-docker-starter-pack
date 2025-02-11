<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\DonationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DonationRepository::class)]
class Donation
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $note = null;

    #[ORM\Column(nullable: true)]
    private ?float $amount = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateDonation = null;

    #[ORM\ManyToOne(inversedBy: 'donations')]
    private ?TypeOperation $typeOperation = null;

    /**
     * @var Collection<int, StorieSolde>
     */
    #[ORM\OneToMany(targetEntity: StorieSolde::class, mappedBy: 'donation')]
    private Collection $storieSoldes;

    /**
     * @var Collection<int, StorieOperation>
     */
    #[ORM\OneToMany(targetEntity: StorieOperation::class, mappedBy: 'donation')]
    private Collection $storieOperations;

    /**
     * @var Collection<int, Programme>
     */
    #[ORM\ManyToMany(targetEntity: Programme::class, mappedBy: 'donation')]
    private Collection $programmes;

    /**
     * @var Collection<int, StorieEvent>
     */
    #[ORM\OneToMany(targetEntity: StorieEvent::class, mappedBy: 'donation')]
    private Collection $storieEvents;

    public function __construct()
    {
        $this->storieSoldes = new ArrayCollection();
        $this->storieOperations = new ArrayCollection();
        $this->programmes = new ArrayCollection();
        $this->storieEvents = new ArrayCollection();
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

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;

        return $this;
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

    public function getDateDonation(): ?\DateTimeImmutable
    {
        return $this->dateDonation;
    }

    public function setDateDonation(?\DateTimeImmutable $dateDonation): static
    {
        $this->dateDonation = $dateDonation;

        return $this;
    }

    public function getTypeOperation(): ?TypeOperation
    {
        return $this->typeOperation;
    }

    public function setTypeOperation(?TypeOperation $typeOperation): static
    {
        $this->typeOperation = $typeOperation;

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
            $storieSolde->setDonation($this);
        }

        return $this;
    }

    public function removeStorieSolde(StorieSolde $storieSolde): static
    {
        if ($this->storieSoldes->removeElement($storieSolde)) {
            // set the owning side to null (unless already changed)
            if ($storieSolde->getDonation() === $this) {
                $storieSolde->setDonation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, StorieOperation>
     */
    public function getStorieOperations(): Collection
    {
        return $this->storieOperations;
    }

    public function addStorieOperation(StorieOperation $storieOperation): static
    {
        if (!$this->storieOperations->contains($storieOperation)) {
            $this->storieOperations->add($storieOperation);
            $storieOperation->setDonation($this);
        }

        return $this;
    }

    public function removeStorieOperation(StorieOperation $storieOperation): static
    {
        if ($this->storieOperations->removeElement($storieOperation)) {
            // set the owning side to null (unless already changed)
            if ($storieOperation->getDonation() === $this) {
                $storieOperation->setDonation(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Programme>
     */
    public function getProgrammes(): Collection
    {
        return $this->programmes;
    }

    public function addProgramme(Programme $programme): static
    {
        if (!$this->programmes->contains($programme)) {
            $this->programmes->add($programme);
            $programme->addDonation($this);
        }

        return $this;
    }

    public function removeProgramme(Programme $programme): static
    {
        if ($this->programmes->removeElement($programme)) {
            $programme->removeDonation($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, StorieEvent>
     */
    public function getStorieEvents(): Collection
    {
        return $this->storieEvents;
    }

    public function addStorieEvent(StorieEvent $storieEvent): static
    {
        if (!$this->storieEvents->contains($storieEvent)) {
            $this->storieEvents->add($storieEvent);
            $storieEvent->setDonation($this);
        }

        return $this;
    }

    public function removeStorieEvent(StorieEvent $storieEvent): static
    {
        if ($this->storieEvents->removeElement($storieEvent)) {
            // set the owning side to null (unless already changed)
            if ($storieEvent->getDonation() === $this) {
                $storieEvent->setDonation(null);
            }
        }

        return $this;
    }
}
