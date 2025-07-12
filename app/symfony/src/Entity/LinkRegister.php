<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\LinkRegisterRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: LinkRegisterRepository::class)]
class LinkRegister
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $token = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $expireDate = null;

    #[ORM\ManyToOne(inversedBy: 'linkRegisters')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'linkRegisters')]
    private ?CategoryFonction $categoryFonction = null;

    /**
     * @var Collection<int, LinkRegisterGroup>
     */
    #[ORM\OneToMany(targetEntity: LinkRegisterGroup::class, mappedBy: 'linkRegister')]
    private Collection $linkRegisterGroups;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $qrcode = null;

    public function __construct()
    {
        $this->linkRegisterGroups = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): static
    {
        $this->token = $token;

        return $this;
    }

    public function getExpireDate(): ?\DateTimeImmutable
    {
        return $this->expireDate;
    }

    public function setExpireDate(?\DateTimeImmutable $expireDate): static
    {
        $this->expireDate = $expireDate;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCategoryFonction(): ?CategoryFonction
    {
        return $this->categoryFonction;
    }

    public function setCategoryFonction(?CategoryFonction $categoryFonction): static
    {
        $this->categoryFonction = $categoryFonction;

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
            $linkRegisterGroup->setLinkRegister($this);
        }

        return $this;
    }

    public function removeLinkRegisterGroup(LinkRegisterGroup $linkRegisterGroup): static
    {
        if ($this->linkRegisterGroups->removeElement($linkRegisterGroup)) {
            // set the owning side to null (unless already changed)
            if ($linkRegisterGroup->getLinkRegister() === $this) {
                $linkRegisterGroup->setLinkRegister(null);
            }
        }

        return $this;
    }

    public function getQrcode(): ?string
    {
        return $this->qrcode;
    }

    public function setQrcode(?string $qrcode): static
    {
        $this->qrcode = $qrcode;

        return $this;
    }
}
