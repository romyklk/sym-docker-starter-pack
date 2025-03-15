<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\GroupMemberListRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: GroupMemberListRepository::class)]
class GroupMemberList
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tag = null;

    #[ORM\ManyToOne(inversedBy: 'groupMemberLists')]
    private ?User $member = null;

    #[ORM\ManyToOne(inversedBy: 'groupMemberLists')]
    private ?GroupMember $groupe = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTag(): ?string
    {
        return $this->tag;
    }

    public function setTag(?string $tag): static
    {
        $this->tag = $tag;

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

    public function getGroupe(): ?GroupMember
    {
        return $this->groupe;
    }

    public function setGroupe(?GroupMember $groupe): static
    {
        $this->groupe = $groupe;

        return $this;
    }
}
