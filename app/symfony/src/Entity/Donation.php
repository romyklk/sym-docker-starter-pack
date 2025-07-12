<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\OperationTypeEnum;
use App\Repository\DonationRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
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

    #[ORM\Column(name: 'type_operation', type: 'string', length: 50, nullable: true, enumType: OperationTypeEnum::class, options: ['default' => 'cash'])]
    private ?OperationTypeEnum $typeOperation = OperationTypeEnum::CASH;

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

    #[ORM\ManyToOne(inversedBy: 'donations')]
    private ?TypeDonation $typeDonation = null;

    #[ORM\ManyToOne(inversedBy: 'donations')]
    private ?Worship $worship = null;

    #[ORM\ManyToOne(inversedBy: 'donations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Entite $entite = null;

    public function __construct()
    {
        $this->storieSoldes = new ArrayCollection();
        $this->storieOperations = new ArrayCollection();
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

    public function getTypeOperation(): ?OperationTypeEnum
    {
        return $this->typeOperation;
    }

    public function setTypeOperation(?OperationTypeEnum $typeOperation): static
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

    public function getTypeDonation(): ?TypeDonation
    {
        return $this->typeDonation;
    }

    public function setTypeDonation(?TypeDonation $typeDonation): static
    {
        $this->typeDonation = $typeDonation;

        return $this;
    }

    public function getWorship(): ?Worship
    {
        return $this->worship;
    }

    public function setWorship(?Worship $worship): static
    {
        $this->worship = $worship;

        return $this;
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
}
