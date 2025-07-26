<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\WorshipRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Auditable]
#[ORM\Entity(repositoryClass: WorshipRepository::class)]
#[Vich\Uploadable]
class Worship
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $subtitle = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $theme = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $subtheme = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $speaker = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $leader = null;

    #[ORM\Column]
    private ?int $estimatedMembers = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $speakerPhoto = null;

    #[Vich\UploadableField(mapping: 'worship_images', fileNameProperty: 'speakerPhoto')]
    private ?File $speakerPhotoFile = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $leaderPhoto = null;

    #[Vich\UploadableField(mapping: 'worship_images', fileNameProperty: 'leaderPhoto')]
    private ?File $leaderPhotoFile = null;

    #[ORM\ManyToOne(inversedBy: 'worships')]
    private ?User $createdBy = null;

    #[ORM\ManyToOne(inversedBy: 'worships')]
    private ?Entite $entity = null;

    /**
     * @var Collection<int, Invite>
     */
    #[ORM\OneToMany(targetEntity: Invite::class, mappedBy: 'worship')]
    private Collection $invites;

    /**
     * @var Collection<int, NewMember>
     */
    #[ORM\OneToMany(targetEntity: NewMember::class, mappedBy: 'worship')]
    private Collection $newMembers;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'worship')]
    private Collection $donations;

    public function __construct()
    {
        $this->invites = new ArrayCollection();
        $this->newMembers = new ArrayCollection();
        $this->donations = new ArrayCollection();
    }

    public function __toString(): string
    {
        return "{$this->entity->getName()} - {$this->name}";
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

    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }

    public function setSubtitle(?string $subtitle): static
    {
        $this->subtitle = $subtitle;

        return $this;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeImmutable $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeImmutable $endDate): static
    {
        $this->endDate = $endDate;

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

    public function getTheme(): ?string
    {
        return $this->theme;
    }

    public function setTheme(?string $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function getSubtheme(): ?string
    {
        return $this->subtheme;
    }

    public function setSubtheme(?string $subtheme): static
    {
        $this->subtheme = $subtheme;

        return $this;
    }

    public function getSpeaker(): ?string
    {
        return $this->speaker;
    }

    public function setSpeaker(?string $speaker): static
    {
        $this->speaker = $speaker;

        return $this;
    }

    public function getLeader(): ?string
    {
        return $this->leader;
    }

    public function setLeader(?string $leader): static
    {
        $this->leader = $leader;

        return $this;
    }

    public function getEstimatedMembers(): ?int
    {
        return $this->estimatedMembers;
    }

    public function setEstimatedMembers(int $estimatedMembers): static
    {
        $this->estimatedMembers = $estimatedMembers;

        return $this;
    }

    public function getSpeakerPhoto(): ?string
    {
        return $this->speakerPhoto;
    }

    public function setSpeakerPhoto(?string $speakerPhoto): static
    {
        $this->speakerPhoto = $speakerPhoto;

        return $this;
    }

    public function getSpeakerPhotoFile(): ?File
    {
        return $this->speakerPhotoFile;
    }

    public function setSpeakerPhotoFile(?File $speakerPhotoFile = null): static
    {
        $this->speakerPhotoFile = $speakerPhotoFile;

        if (null !== $speakerPhotoFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getLeaderPhoto(): ?string
    {
        return $this->leaderPhoto;
    }

    public function setLeaderPhoto(?string $leaderPhoto): static
    {
        $this->leaderPhoto = $leaderPhoto;

        return $this;
    }

    public function getLeaderPhotoFile(): ?File
    {
        return $this->leaderPhotoFile;
    }

    public function setLeaderPhotoFile(?File $leaderPhotoFile = null): static
    {
        $this->leaderPhotoFile = $leaderPhotoFile;

        if (null !== $leaderPhotoFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }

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

    public function getEntity(): ?Entite
    {
        return $this->entity;
    }

    public function setEntity(?Entite $entity): static
    {
        $this->entity = $entity;

        return $this;
    }

    /**
     * @return Collection<int, Invite>
     */
    public function getInvites(): Collection
    {
        return $this->invites;
    }

    public function addInvite(Invite $invite): static
    {
        if (!$this->invites->contains($invite)) {
            $this->invites->add($invite);
            $invite->setWorship($this);
        }

        return $this;
    }

    public function removeInvite(Invite $invite): static
    {
        if ($this->invites->removeElement($invite)) {
            // set the owning side to null (unless already changed)
            if ($invite->getWorship() === $this) {
                $invite->setWorship(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, NewMember>
     */
    public function getNewMembers(): Collection
    {
        return $this->newMembers;
    }

    public function addNewMember(NewMember $newMember): static
    {
        if (!$this->newMembers->contains($newMember)) {
            $this->newMembers->add($newMember);
            $newMember->setWorship($this);
        }

        return $this;
    }

    public function removeNewMember(NewMember $newMember): static
    {
        if ($this->newMembers->removeElement($newMember)) {
            // set the owning side to null (unless already changed)
            if ($newMember->getWorship() === $this) {
                $newMember->setWorship(null);
            }
        }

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
            $donation->setWorship($this);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // set the owning side to null (unless already changed)
            if ($donation->getWorship() === $this) {
                $donation->setWorship(null);
            }
        }

        return $this;
    }
}
