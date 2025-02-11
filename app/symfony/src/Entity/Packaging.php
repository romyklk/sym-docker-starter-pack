<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\PackagingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PackagingRepository::class)]
class Packaging
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbEntite = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbUser = null;

    #[ORM\Column(nullable: true)]
    private ?int $countManager = null;

    #[ORM\Column(nullable: true)]
    private ?float $price = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $state = null;

    #[ORM\Column(nullable: true)]
    private ?int $delailByMounth = null;

    /**
     * @var Collection<int, Subscription>
     */
    #[ORM\OneToMany(targetEntity: Subscription::class, mappedBy: 'packaging')]
    private Collection $subscriptions;

    /**
     * @var Collection<int, StorieEvent>
     */
    #[ORM\OneToMany(targetEntity: StorieEvent::class, mappedBy: 'packaging')]
    private Collection $storieEvents;

    public function __construct()
    {
        $this->subscriptions = new ArrayCollection();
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

    public function getNbEntite(): ?int
    {
        return $this->nbEntite;
    }

    public function setNbEntite(?int $nbEntite): static
    {
        $this->nbEntite = $nbEntite;

        return $this;
    }

    public function getNbUser(): ?int
    {
        return $this->nbUser;
    }

    public function setNbUser(?int $nbUser): static
    {
        $this->nbUser = $nbUser;

        return $this;
    }

    public function getCountManager(): ?int
    {
        return $this->countManager;
    }

    public function setCountManager(?int $countManager): static
    {
        $this->countManager = $countManager;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): static
    {
        $this->state = $state;

        return $this;
    }

    public function getDelailByMounth(): ?int
    {
        return $this->delailByMounth;
    }

    public function setDelailByMounth(?int $delailByMounth): static
    {
        $this->delailByMounth = $delailByMounth;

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
            $subscription->setPackaging($this);
        }

        return $this;
    }

    public function removeSubscription(Subscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription)) {
            // set the owning side to null (unless already changed)
            if ($subscription->getPackaging() === $this) {
                $subscription->setPackaging(null);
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
            $storieEvent->setPackaging($this);
        }

        return $this;
    }

    public function removeStorieEvent(StorieEvent $storieEvent): static
    {
        if ($this->storieEvents->removeElement($storieEvent)) {
            // set the owning side to null (unless already changed)
            if ($storieEvent->getPackaging() === $this) {
                $storieEvent->setPackaging(null);
            }
        }

        return $this;
    }
}
