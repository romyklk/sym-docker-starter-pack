<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use App\Repository\UserRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[Auditable]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: false)]
#[UniqueEntity(
    fields: ['email'],
    message: 'app.member.add.form.validation.email.exists',
)]
#[Vich\Uploadable]
#[ORM\HasLifecycleCallbacks]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use TimestampableTrait;

    #[ORM\Column(name: 'deleted_at', type: 'datetime', nullable: true)]
    private ?\DateTime $deletedAt = null;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 10)]
    private ?GenderEnum $gender = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeImmutable $birthdate = null;

    #[ORM\Column]
    private ?bool $enabled = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $username = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $picture = null;

    #[Vich\UploadableField(mapping: 'member_pictures', fileNameProperty: 'picture')]
    private ?File $pictureFile = null;

    #[ORM\Column(length: 50, options: ['default' => RoleEnum::ROLE_USER])]
    protected RoleEnum $role = RoleEnum::ROLE_USER;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Fonction $fonction = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Entite $entite = null;

    private ?string $plainPassword = null;

    /**
     * @var Collection<int, LinkRegister>
     */
    #[ORM\OneToMany(targetEntity: LinkRegister::class, mappedBy: 'user')]
    private Collection $linkRegisters;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $code_postal = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $phone = null;

    /**
     * @var Collection<int, GroupMemberList>
     */
    #[ORM\OneToMany(targetEntity: GroupMemberList::class, mappedBy: 'member')]
    private Collection $groupMemberLists;

    /**
     * @var Collection<int, LinkRegisterGroup>
     */
    #[ORM\OneToMany(targetEntity: LinkRegisterGroup::class, mappedBy: 'member')]
    private Collection $linkRegisterGroups;

    /**
     * @var Collection<int, Budget>
     */
    #[ORM\OneToMany(targetEntity: Budget::class, mappedBy: 'createdBy')]
    private Collection $budgets;

    /**
     * @var Collection<int, Expense>
     */
    #[ORM\OneToMany(targetEntity: Expense::class, mappedBy: 'createdBy')]
    private Collection $expenses;

    /**
     * @var Collection<int, NewMember>
     */
    #[ORM\OneToMany(targetEntity: NewMember::class, mappedBy: 'createdBy')]
    private Collection $newMembers;

    /**
     * @var Collection<int, Worship>
     */
    #[ORM\OneToMany(targetEntity: Worship::class, mappedBy: 'createdBy')]
    private Collection $worships;

    /**
     * @var Collection<int, Invite>
     */
    #[ORM\OneToMany(targetEntity: Invite::class, mappedBy: 'createdBy')]
    private Collection $invites;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Organization $organization = null;

    /**
     * @var Collection<int, Meeting>
     */
    #[ORM\OneToMany(targetEntity: Meeting::class, mappedBy: 'member')]
    private Collection $meetings;

    /**
     * @var Collection<int, Availability>
     */
    #[ORM\OneToMany(targetEntity: Availability::class, mappedBy: 'createdBy')]
    private Collection $availabilities;

    /**
     * @var Collection<int, Availability>
     */
    #[ORM\OneToMany(targetEntity: Availability::class, mappedBy: 'member')]
    private Collection $availabilitiesUsers;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripeCustomer = null;

    /**
     * @var Collection<int, Payment>
     */
    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'user')]
    private Collection $payments;

    /**
     * @var Collection<int, Subscription>
     */
    #[ORM\OneToMany(targetEntity: Subscription::class, mappedBy: 'user')]
    private Collection $subscriptions;

    /**
     * @var Collection<int, EmailOperator>
     */
    #[ORM\OneToMany(targetEntity: EmailOperator::class, mappedBy: 'createdBy')]
    private Collection $emailOperators;

    /**
     * @var Collection<int, Contribution>
     */
    #[ORM\OneToMany(targetEntity: Contribution::class, mappedBy: 'createdBy')]
    private Collection $contributions;

    /**
     * @var Collection<int, ContributionTransaction>
     */
    #[ORM\OneToMany(targetEntity: ContributionTransaction::class, mappedBy: 'createdBy')]
    private Collection $contributionTransactions;

    public function __construct()
    {
        $this->linkRegisters = new ArrayCollection();
        $this->groupMemberLists = new ArrayCollection();
        $this->linkRegisterGroups = new ArrayCollection();
        $this->budgets = new ArrayCollection();
        $this->expenses = new ArrayCollection();
        $this->newMembers = new ArrayCollection();
        $this->worships = new ArrayCollection();
        $this->invites = new ArrayCollection();
        $this->meetings = new ArrayCollection();
        $this->availabilities = new ArrayCollection();
        $this->availabilitiesUsers = new ArrayCollection();
        $this->payments = new ArrayCollection();
        $this->subscriptions = new ArrayCollection();
        $this->emailOperators = new ArrayCollection();
        $this->contributions = new ArrayCollection();
        $this->contributionTransactions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return ucfirst($this->lastName).' '.ucfirst($this->firstName);
    }

    public function __toString(): string
    {
        return ucfirst($this->lastName).' '.ucfirst($this->firstName);
    }

    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    public function setPlainPassword(?string $plainPassword): self
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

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

    public function isEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): static
    {
        $this->enabled = $enabled;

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

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPicture(): ?string
    {
        return $this->picture;
    }

    public function setPicture(?string $picture): static
    {
        $this->picture = $picture;

        return $this;
    }

    public function setPictureFile(?File $pictureFile = null): void
    {
        $this->pictureFile = $pictureFile;

        if (null !== $pictureFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getPictureFile(): ?File
    {
        return $this->pictureFile;
    }

    public function getRole(): RoleEnum
    {
        return $this->role;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles[] = $this->role->value;

        if (!in_array('ROLE_USER', $roles)) {
            $roles[] = 'ROLE_USER';
        }

        return array_unique($roles);
    }

    public function setRole(RoleEnum $role): void
    {
        $this->role = $role;
    }

    public function getFonction(): ?Fonction
    {
        return $this->fonction;
    }

    public function setFonction(?Fonction $fonction): static
    {
        $this->fonction = $fonction;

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
            $linkRegister->setUser($this);
        }

        return $this;
    }

    public function removeLinkRegister(LinkRegister $linkRegister): static
    {
        if ($this->linkRegisters->removeElement($linkRegister)) {
            // set the owning side to null (unless already changed)
            if ($linkRegister->getUser() === $this) {
                $linkRegister->setUser(null);
            }
        }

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

    public function getCodePostal(): ?string
    {
        return $this->code_postal;
    }

    public function setCodePostal(?string $code_postal): static
    {
        $this->code_postal = $code_postal;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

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

    public function getBirthdate(): ?\DateTimeImmutable
    {
        return $this->birthdate;
    }

    public function setBirthdate(?\DateTimeImmutable $birthdate): static
    {
        $this->birthdate = $birthdate ? \DateTimeImmutable::createFromFormat('Y-m-d', $birthdate->format('Y-m-d')) : null;

        return $this;
    }

    /**
     * @return Collection<int, GroupMemberList>
     */
    public function getGroupMemberLists(): Collection
    {
        return $this->groupMemberLists;
    }

    public function addGroupMemberList(GroupMemberList $groupMemberList): static
    {
        if (!$this->groupMemberLists->contains($groupMemberList)) {
            $this->groupMemberLists->add($groupMemberList);
            $groupMemberList->setMember($this);
        }

        return $this;
    }

    public function removeGroupMemberList(GroupMemberList $groupMemberList): static
    {
        if ($this->groupMemberLists->removeElement($groupMemberList)) {
            // set the owning side to null (unless already changed)
            if ($groupMemberList->getMember() === $this) {
                $groupMemberList->setMember(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, LinkRegisterGroup>
     */
    public function getLinkRegisterGroups(): Collection
    {
        return $this->linkRegisterGroups;
    }

    public function addLinkRegisterGroup(LinkRegisterGroup $linkRegisterGroup): static
    {
        if (!$this->linkRegisterGroups->contains($linkRegisterGroup)) {
            $this->linkRegisterGroups->add($linkRegisterGroup);
            $linkRegisterGroup->setMember($this);
        }

        return $this;
    }

    public function removeLinkRegisterGroup(LinkRegisterGroup $linkRegisterGroup): static
    {
        if ($this->linkRegisterGroups->removeElement($linkRegisterGroup)) {
            // set the owning side to null (unless already changed)
            if ($linkRegisterGroup->getMember() === $this) {
                $linkRegisterGroup->setMember(null);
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
            $budget->setCreatedBy($this);
        }

        return $this;
    }

    public function removeBudget(Budget $budget): static
    {
        if ($this->budgets->removeElement($budget)) {
            // set the owning side to null (unless already changed)
            if ($budget->getCreatedBy() === $this) {
                $budget->setCreatedBy(null);
            }
        }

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
            $expense->setCreatedBy($this);
        }

        return $this;
    }

    public function removeExpense(Expense $expense): static
    {
        if ($this->expenses->removeElement($expense)) {
            // set the owning side to null (unless already changed)
            if ($expense->getCreatedBy() === $this) {
                $expense->setCreatedBy(null);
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
            $newMember->setCreatedBy($this);
        }

        return $this;
    }

    public function removeNewMember(NewMember $newMember): static
    {
        if ($this->newMembers->removeElement($newMember)) {
            // set the owning side to null (unless already changed)
            if ($newMember->getCreatedBy() === $this) {
                $newMember->setCreatedBy(null);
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
            $worship->setCreatedBy($this);
        }

        return $this;
    }

    public function removeWorship(Worship $worship): static
    {
        if ($this->worships->removeElement($worship)) {
            // set the owning side to null (unless already changed)
            if ($worship->getCreatedBy() === $this) {
                $worship->setCreatedBy(null);
            }
        }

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
            $invite->setCreatedBy($this);
        }

        return $this;
    }

    public function removeInvite(Invite $invite): static
    {
        if ($this->invites->removeElement($invite)) {
            // set the owning side to null (unless already changed)
            if ($invite->getCreatedBy() === $this) {
                $invite->setCreatedBy(null);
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
            $meeting->setMember($this);
        }

        return $this;
    }

    public function removeMeeting(Meeting $meeting): static
    {
        if ($this->meetings->removeElement($meeting)) {
            // set the owning side to null (unless already changed)
            if ($meeting->getMember() === $this) {
                $meeting->setMember(null);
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
            $availability->setCreatedBy($this);
        }

        return $this;
    }

    public function removeAvailability(Availability $availability): static
    {
        if ($this->availabilities->removeElement($availability)) {
            // set the owning side to null (unless already changed)
            if ($availability->getCreatedBy() === $this) {
                $availability->setCreatedBy(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Availability>
     */
    public function getAvailabilitiesUsers(): Collection
    {
        return $this->availabilitiesUsers;
    }

    public function addAvailabilitiesUser(Availability $availabilitiesUser): static
    {
        if (!$this->availabilitiesUsers->contains($availabilitiesUser)) {
            $this->availabilitiesUsers->add($availabilitiesUser);
            $availabilitiesUser->setMember($this);
        }

        return $this;
    }

    public function removeAvailabilitiesUser(Availability $availabilitiesUser): static
    {
        if ($this->availabilitiesUsers->removeElement($availabilitiesUser)) {
            // set the owning side to null (unless already changed)
            if ($availabilitiesUser->getMember() === $this) {
                $availabilitiesUser->setMember(null);
            }
        }

        return $this;
    }

    public function getStripeCustomer(): ?string
    {
        return $this->stripeCustomer;
    }

    public function setStripeCustomer(?string $stripeCustomer): static
    {
        $this->stripeCustomer = $stripeCustomer;

        return $this;
    }

    /**
     * @return Collection<int, Payment>
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    public function addPayment(Payment $payment): static
    {
        if (!$this->payments->contains($payment)) {
            $this->payments->add($payment);
            $payment->setUser($this);
        }

        return $this;
    }

    public function removePayment(Payment $payment): static
    {
        if ($this->payments->removeElement($payment)) {
            // set the owning side to null (unless already changed)
            if ($payment->getUser() === $this) {
                $payment->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Subscription>
     */
    public function getSubscriptions(): Collection
    {
        return $this->subscriptions;
    }

    public function addSubscription(Subscription $subscription): static
    {
        if (!$this->subscriptions->contains($subscription)) {
            $this->subscriptions->add($subscription);
            $subscription->setUser($this);
        }

        return $this;
    }

    public function removeSubscription(Subscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription)) {
            // set the owning side to null (unless already changed)
            if ($subscription->getUser() === $this) {
                $subscription->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, EmailOperator>
     */
    public function getEmailOperators(): Collection
    {
        return $this->emailOperators;
    }

    public function addEmailOperator(EmailOperator $emailOperator): static
    {
        if (!$this->emailOperators->contains($emailOperator)) {
            $this->emailOperators->add($emailOperator);
            $emailOperator->setCreatedBy($this);
        }

        return $this;
    }

    public function removeEmailOperator(EmailOperator $emailOperator): static
    {
        if ($this->emailOperators->removeElement($emailOperator)) {
            // set the owning side to null (unless already changed)
            if ($emailOperator->getCreatedBy() === $this) {
                $emailOperator->setCreatedBy(null);
            }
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
            $contribution->setCreatedBy($this);
        }

        return $this;
    }

    public function removeContribution(Contribution $contribution): static
    {
        if ($this->contributions->removeElement($contribution)) {
            // set the owning side to null (unless already changed)
            if ($contribution->getCreatedBy() === $this) {
                $contribution->setCreatedBy(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ContributionTransaction>
     */
    public function getContributionTransactions(): Collection
    {
        return $this->contributionTransactions;
    }

    public function addContributionTransaction(ContributionTransaction $contributionTransaction): static
    {
        if (!$this->contributionTransactions->contains($contributionTransaction)) {
            $this->contributionTransactions->add($contributionTransaction);
            $contributionTransaction->setCreatedBy($this);
        }

        return $this;
    }

    public function removeContributionTransaction(ContributionTransaction $contributionTransaction): static
    {
        if ($this->contributionTransactions->removeElement($contributionTransaction)) {
            // set the owning side to null (unless already changed)
            if ($contributionTransaction->getCreatedBy() === $this) {
                $contributionTransaction->setCreatedBy(null);
            }
        }

        return $this;
    }
}
