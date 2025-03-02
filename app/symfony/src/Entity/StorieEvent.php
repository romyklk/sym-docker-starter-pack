<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\StorieEventRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StorieEventRepository::class)]
class StorieEvent
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?User $author = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Entite $entite = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Packaging $packaging = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Subscription $subscription = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Organization $organization = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Programme $programme = null;

    #[ORM\ManyToOne(inversedBy: 'storieEvents')]
    private ?Donation $donation = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAuthor(): ?User
    {
        return $this->author;
    }

    public function setAuthor(?User $author): static
    {
        $this->author = $author;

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

    public function getPackaging(): ?Packaging
    {
        return $this->packaging;
    }

    public function setPackaging(?Packaging $packaging): static
    {
        $this->packaging = $packaging;

        return $this;
    }

    public function getSubscription(): ?Subscription
    {
        return $this->subscription;
    }

    public function setSubscription(?Subscription $subscription): static
    {
        $this->subscription = $subscription;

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

    public function getProgramme(): ?Programme
    {
        return $this->programme;
    }

    public function setProgramme(?Programme $programme): static
    {
        $this->programme = $programme;

        return $this;
    }

    public function getDonation(): ?Donation
    {
        return $this->donation;
    }

    public function setDonation(?Donation $donation): static
    {
        $this->donation = $donation;

        return $this;
    }
}
