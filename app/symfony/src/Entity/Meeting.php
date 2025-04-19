<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\GenderEnum;
use App\Enum\MeetingModeEnum;
use App\Enum\MeetingStatusEnum;
use App\Enum\MeetingTypeEnum;
use App\Repository\MeetingRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: MeetingRepository::class)]
class Meeting
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'meetings')]
    private ?Entite $entite = null;

    #[ORM\Column(length: 255, nullable: true, enumType: GenderEnum::class, options: ['default' => 'MAN'])]
    private ?GenderEnum $gender = GenderEnum::MAN;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $phone = null;

    #[ORM\ManyToOne(inversedBy: 'meetings')]
    private ?User $member = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $subject = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private ?int $numberOfPeople = null;

    #[ORM\Column(length: 255, nullable: true, enumType: MeetingStatusEnum::class, options: ['default' => 'in_progress'])]
    private ?MeetingStatusEnum $status = MeetingStatusEnum::IN_PROGRESS;

    #[ORM\Column(length: 255, nullable: true, enumType: MeetingModeEnum::class, options: ['default' => 'presentiel'])]
    private ?MeetingModeEnum $mode = MeetingModeEnum::PRESENTIEL;

    #[ORM\Column(length: 255, nullable: true, enumType: MeetingTypeEnum::class, options: ['default' => 'confession'])]
    private ?MeetingTypeEnum $type = MeetingTypeEnum::CONFESSION;

    /**
     * @var Collection<int, Availability>
     */
    #[ORM\OneToMany(targetEntity: Availability::class, mappedBy: 'meeting')]
    private Collection $availabilities;

    public function __construct()
    {
        $this->availabilities = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getFirstName().' '.$this->getLastName();
    }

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

    public function getGender(): ?GenderEnum
    {
        return $this->gender;
    }

    public function setGender(?GenderEnum $gender): static
    {
        $this->gender = $gender;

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

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;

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

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getMember(): ?User
    {
        return $this->member;
    }

    public function setMember(?User $member): static
    {
        $this->member = $member;

        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): static
    {
        $this->subject = $subject;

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

    public function getNumberOfPeople(): ?int
    {
        return $this->numberOfPeople;
    }

    public function setNumberOfPeople(int $numberOfPeople): static
    {
        $this->numberOfPeople = $numberOfPeople;

        return $this;
    }

    public function getStatus(): ?MeetingStatusEnum
    {
        return $this->status;
    }

    public function setStatus(?MeetingStatusEnum $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getMode(): ?MeetingModeEnum
    {
        return $this->mode;
    }

    public function setMode(?MeetingModeEnum $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function getType(): ?MeetingTypeEnum
    {
        return $this->type;
    }

    public function setType(?MeetingTypeEnum $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, Availability>
     */
    public function getAvailabilities(): Collection
    {
        return $this->availabilities;
    }

    public function addAvailability(Availability $availability): static
    {
        if (!$this->availabilities->contains($availability)) {
            $this->availabilities->add($availability);
            $availability->setMeeting($this);
        }

        return $this;
    }

    public function removeAvailability(Availability $availability): static
    {
        if ($this->availabilities->removeElement($availability)) {
            // set the owning side to null (unless already changed)
            if ($availability->getMeeting() === $this) {
                $availability->setMeeting(null);
            }
        }

        return $this;
    }
}
