<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\OrganizationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrganizationRepository::class)]
class Organization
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
     * @var Collection<int, Subscription>
     */
    #[ORM\OneToMany(targetEntity: Subscription::class, mappedBy: 'organization')]
    private Collection $subscriptions;

    /**
     * @var Collection<int, Entite>
     */
    #[ORM\OneToMany(targetEntity: Entite::class, mappedBy: 'organization')]
    private Collection $entites;

    /**
     * @var Collection<int, StorieEvent>
     */
    #[ORM\OneToMany(targetEntity: StorieEvent::class, mappedBy: 'organization')]
    private Collection $storieEvents;

    public function __construct()
    {
        $this->subscriptions = new ArrayCollection();
        $this->entites = new ArrayCollection();
        $this->storieEvents = new ArrayCollection();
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
            $subscription->setOrganization($this);
        }

        return $this;
    }

    public function removeSubscription(Subscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription)) {
            // set the owning side to null (unless already changed)
            if ($subscription->getOrganization() === $this) {
                $subscription->setOrganization(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Entite>
     */
    public function getEntites(): Collection
    {
        return $this->entites;
    }

    public function addEntite(Entite $entite): static
    {
        if (!$this->entites->contains($entite)) {
            $this->entites->add($entite);
            $entite->setOrganization($this);
        }

        return $this;
    }

    public function removeEntite(Entite $entite): static
    {
        if ($this->entites->removeElement($entite)) {
            // set the owning side to null (unless already changed)
            if ($entite->getOrganization() === $this) {
                $entite->setOrganization(null);
            }
        }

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
            $storieEvent->setOrganization($this);
        }

        return $this;
    }

    public function removeStorieEvent(StorieEvent $storieEvent): static
    {
        if ($this->storieEvents->removeElement($storieEvent)) {
            // set the owning side to null (unless already changed)
            if ($storieEvent->getOrganization() === $this) {
                $storieEvent->setOrganization(null);
            }
        }

        return $this;
    }
}
