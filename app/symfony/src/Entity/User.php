<?php

namespace App\Entity;

use App\Enum\RoleEnum;
use App\Enum\GenderEnum;
use App\Entity\StorieEvent;
use App\Entity\LinkRegister;
use Doctrine\ORM\Mapping as ORM;
use App\Repository\UserRepository;
use App\Entity\Traits\TimestampableTrait;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt', timeAware: false, hardDelete: false)]
#[UniqueEntity(
    fields: ['email'],
    message: 'Cet email est déjà utilisé.',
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

    #[ORM\Column(length: 255)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 10)]
    private ?GenderEnum $gender = null;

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

    /**
     * @var Collection<int, StorieEvent>
     */
    #[ORM\OneToMany(targetEntity: StorieEvent::class, mappedBy: 'author')]
    private Collection $storieEvents;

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


    public function __construct()
    {
        $this->storieEvents = new ArrayCollection();
        $this->linkRegisters = new ArrayCollection();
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
        return ucfirst($this->lastName) . ' ' . ucfirst($this->firstName);
    }

    public function __toString(): string
    {
        return ucfirst($this->lastName) . ' ' . ucfirst($this->firstName);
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
            // It is required that at least one field changes if you are using doctrine
            // otherwise the event listeners won't be called and the file is lost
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
            $storieEvent->setAuthor($this);
        }

        return $this;
    }

    public function removeStorieEvent(StorieEvent $storieEvent): static
    {
        if ($this->storieEvents->removeElement($storieEvent)) {
            // set the owning side to null (unless already changed)
            if ($storieEvent->getAuthor() === $this) {
                $storieEvent->setAuthor(null);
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
}
