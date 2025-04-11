<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\OperationTypeEnum;
use App\Repository\StorieSoldeRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: StorieSoldeRepository::class)]
class StorieSolde
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $amount = null;

    #[ORM\ManyToOne(inversedBy: 'storieSoldes')]
    private ?Donation $donation = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true, enumType: OperationTypeEnum::class)]
    private ?OperationTypeEnum $typeOperation = null;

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

    public function getDonation(): ?Donation
    {
        return $this->donation;
    }

    public function setDonation(?Donation $donation): static
    {
        $this->donation = $donation;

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
}
