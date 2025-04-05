<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\GenderEnum;
use App\Enum\InvitedByEnum;
use App\Enum\ReceptionFeedbackEnum;
use App\Repository\NewMemberRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[Auditable]
#[ORM\Entity(repositoryClass: NewMemberRepository::class)]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: false)]
#[ORM\HasLifecycleCallbacks]
class NewMember
{
    use TimestampableTrait;

    #[ORM\Column(name: 'deleted_at', type: 'datetime', nullable: true)]
    private ?\DateTime $deletedAt = null;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'newMembers')]
    private ?User $createdBy = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?GenderEnum $gender = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'newMembers')]
    private ?Worship $worship = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?InvitedByEnum $invitedBy = null;

    #[ORM\Column(nullable: true)]
    private ?bool $hasChurch = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?ReceptionFeedbackEnum $receptionFeedback = null;

    public function __toString(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getGender(): ?GenderEnum
    {
        return $this->gender;
    }

    public function setGender(?GenderEnum $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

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

    public function getWorship(): ?Worship
    {
        return $this->worship;
    }

    public function setWorship(?Worship $worship): static
    {
        $this->worship = $worship;

        return $this;
    }

    public function getInvitedBy(): ?InvitedByEnum
    {
        return $this->invitedBy;
    }

    public function setInvitedBy(?InvitedByEnum $invitedBy): static
    {
        $this->invitedBy = $invitedBy;

        return $this;
    }

    public function hasChurch(): ?bool
    {
        return $this->hasChurch;
    }

    public function setHasChurch(?bool $hasChurch): static
    {
        $this->hasChurch = $hasChurch;

        return $this;
    }

    public function getReceptionFeedback(): ?ReceptionFeedbackEnum
    {
        return $this->receptionFeedback;
    }

    public function setReceptionFeedback(?ReceptionFeedbackEnum $receptionFeedback): static
    {
        $this->receptionFeedback = $receptionFeedback;

        return $this;
    }

    public function getDeletedAt(): ?\DateTime
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTime $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }
}
