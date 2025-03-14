<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\GroupMemberRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: GroupMemberRepository::class)]
class GroupMember
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    /**
     * @var Collection<int, GroupMemberList>
     */
    #[ORM\OneToMany(targetEntity: GroupMemberList::class, mappedBy: 'groupe')]
    private Collection $groupMemberLists;

    #[ORM\ManyToOne(inversedBy: 'groupMembers')]
    private ?Entite $entite = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $typeColor = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $picture = null;

    public function __construct()
    {
        $this->groupMemberLists = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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
            $groupMemberList->setGroupe($this);
        }

        return $this;
    }

    public function removeGroupMemberList(GroupMemberList $groupMemberList): static
    {
        if ($this->groupMemberLists->removeElement($groupMemberList)) {
            // set the owning side to null (unless already changed)
            if ($groupMemberList->getGroupe() === $this) {
                $groupMemberList->setGroupe(null);
            }
        }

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

    public function getTypeColor(): ?string
    {
        return $this->typeColor;
    }

    public function setTypeColor(?string $typeColor): static
    {
        $this->typeColor = $typeColor;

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
}
