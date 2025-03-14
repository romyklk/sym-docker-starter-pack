<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\LinkRegisterGroupRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: LinkRegisterGroupRepository::class)]
class LinkRegisterGroup
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'linkRegisterGroups')]
    private ?User $member = null;

    #[ORM\ManyToOne(inversedBy: 'linkRegisterGroups')]
    private ?LinkRegister $linkRegister = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getLinkRegister(): ?LinkRegister
    {
        return $this->linkRegister;
    }

    public function setLinkRegister(?LinkRegister $linkRegister): static
    {
        $this->linkRegister = $linkRegister;

        return $this;
    }
}
