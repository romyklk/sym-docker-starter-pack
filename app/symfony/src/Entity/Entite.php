<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\EntiteRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: EntiteRepository::class)]
class Entite
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?float $solde = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'entite')]
    private Collection $users;

    #[ORM\ManyToOne(inversedBy: 'entites')]
    private ?Organization $organization = null;

    /**
     * @var Collection<int, Budget>
     */
    #[ORM\OneToMany(targetEntity: Budget::class, mappedBy: 'entity')]
    private Collection $budgets;

    /**
     * @var Collection<int, GroupMember>
     */
    #[ORM\OneToMany(targetEntity: GroupMember::class, mappedBy: 'entite')]
    private Collection $groupMembers;

    /**
     * @var Collection<int, Worship>
     */
    #[ORM\OneToMany(targetEntity: Worship::class, mappedBy: 'entity')]
    private Collection $worships;

    #[ORM\ManyToOne(inversedBy: 'entites')]
    private ?Address $address = null;

    /**
     * @var Collection<int, Meeting>
     */
    #[ORM\OneToMany(targetEntity: Meeting::class, mappedBy: 'entite')]
    private Collection $meetings;

    /**
     * @var Collection<int, Availability>
     */
    #[ORM\OneToMany(targetEntity: Availability::class, mappedBy: 'entite')]
    private Collection $availabilities;

    /**
     * @var Collection<int, EntiteDuplicationQuota>
     */
    #[ORM\OneToMany(targetEntity: EntiteDuplicationQuota::class, mappedBy: 'entite')]
    private Collection $duplicationQuotas;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\OneToMany(targetEntity: Donation::class, mappedBy: 'entite')]
    private Collection $donations;

    /**
     * @var Collection<int, Contribution>
     */
    #[ORM\OneToMany(targetEntity: Contribution::class, mappedBy: 'church')]
    private Collection $contributions;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->budgets = new ArrayCollection();
        $this->groupMembers = new ArrayCollection();
        $this->worships = new ArrayCollection();
        $this->meetings = new ArrayCollection();
        $this->availabilities = new ArrayCollection();
        $this->duplicationQuotas = new ArrayCollection();
        $this->donations = new ArrayCollection();
        $this->contributions = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getName();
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

    public function getSolde(): ?float
    {
        return $this->solde;
    }

    public function setSolde(?float $solde): static
    {
        $this->solde = $solde;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setEntite($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getEntite() === $this) {
                $user->setEntite(null);
            }
        }

        return $this;
    }

    public function getOrganization(): ?Organization
    {
        return $this->organization;
    }

    public function setOrganization(?Organization $organization): static
    {
        $this->organization = $organization;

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
            $budget->setEntity($this);
        }

        return $this;
    }

    public function removeBudget(Budget $budget): static
    {
        if ($this->budgets->removeElement($budget)) {
            // set the owning side to null (unless already changed)
            if ($budget->getEntity() === $this) {
                $budget->setEntity(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, GroupMember>
     */
    public function getGroupMembers(): Collection
    {
        return $this->groupMembers;
    }

    public function addGroupMember(GroupMember $groupMember): static
    {
        if (!$this->groupMembers->contains($groupMember)) {
            $this->groupMembers->add($groupMember);
            $groupMember->setEntite($this);
        }

        return $this;
    }

    public function removeGroupMember(GroupMember $groupMember): static
    {
        if ($this->groupMembers->removeElement($groupMember)) {
            // set the owning side to null (unless already changed)
            if ($groupMember->getEntite() === $this) {
                $groupMember->setEntite(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Worship>
     */
    public function getWorships(): Collection
    {
        return $this->worships;
    }

    public function addWorship(Worship $worship): static
    {
        if (!$this->worships->contains($worship)) {
            $this->worships->add($worship);
            $worship->setEntity($this);
        }

        return $this;
    }

    public function removeWorship(Worship $worship): static
    {
        if ($this->worships->removeElement($worship)) {
            // set the owning side to null (unless already changed)
            if ($worship->getEntity() === $this) {
                $worship->setEntity(null);
            }
        }

        return $this;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): static
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @return Collection<int, Meeting>
     */
    public function getMeetings(): Collection
    {
        return $this->meetings;
    }

    public function addMeeting(Meeting $meeting): static
    {
        if (!$this->meetings->contains($meeting)) {
            $this->meetings->add($meeting);
            $meeting->setEntite($this);
        }

        return $this;
    }

    public function removeMeeting(Meeting $meeting): static
    {
        if ($this->meetings->removeElement($meeting)) {
            // set the owning side to null (unless already changed)
            if ($meeting->getEntite() === $this) {
                $meeting->setEntite(null);
            }
        }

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
            $availability->setEntite($this);
        }

        return $this;
    }

    public function removeAvailability(Availability $availability): static
    {
        if ($this->availabilities->removeElement($availability)) {
            // set the owning side to null (unless already changed)
            if ($availability->getEntite() === $this) {
                $availability->setEntite(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EntiteDuplicationQuota>
     */
    public function getDuplicationQuotas(): Collection
    {
        return $this->duplicationQuotas;
    }

    public function addDuplicationQuota(EntiteDuplicationQuota $duplicationQuota): static
    {
        if (!$this->duplicationQuotas->contains($duplicationQuota)) {
            $this->duplicationQuotas->add($duplicationQuota);
            $duplicationQuota->setEntite($this);
        }

        return $this;
    }

    public function removeDuplicationQuota(EntiteDuplicationQuota $duplicationQuota): static
    {
        if ($this->duplicationQuotas->removeElement($duplicationQuota)) {
            // set the owning side to null (unless already changed)
            if ($duplicationQuota->getEntite() === $this) {
                $duplicationQuota->setEntite(null);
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
            $donation->setEntite($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Contribution>
     */
    public function getContributions(): Collection
    {
        return $this->contributions;
    }

    public function addContribution(Contribution $contribution): static
    {
        if (!$this->contributions->contains($contribution)) {
            $this->contributions->add($contribution);
            $contribution->setChurch($this);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        if ($this->donations->removeElement($donation)) {
            // set the owning side to null (unless already changed)
            if ($donation->getEntite() === $this) {
                $donation->setEntite(null);

            }
        }
        return $this;
    }
    
    public function removeContribution(Contribution $contribution): static
    {
        if ($this->contributions->removeElement($contribution)) {
            // set the owning side to null (unless already changed)
            if ($contribution->getChurch() === $this) {
                $contribution->setChurch(null);
            }
        }

        return $this;
    }
}
