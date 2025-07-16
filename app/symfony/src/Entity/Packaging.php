<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\PackagingRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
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

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripePrice = null;

    /**
     * @var Collection<int, Subscription>
     */
    #[ORM\OneToMany(targetEntity: Subscription::class, mappedBy: 'packaging')]
    private Collection $subscriptions;

    #[ORM\Column(nullable: true)]
    private ?int $maxDuplicationsPerMonth = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option4 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option5 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option6 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option7 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option8 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option9 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $option10 = null;

    public function __construct()
    {
        $this->subscriptions = new ArrayCollection();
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

    public function getStripePrice(): ?string
    {
        return $this->stripePrice;
    }

    public function setStripePrice(?string $stripePrice): static
    {
        $this->stripePrice = $stripePrice;

        return $this;
    }

    public function getMaxDuplicationsPerMonth(): ?int
    {
        return $this->maxDuplicationsPerMonth;
    }

    public function setMaxDuplicationsPerMonth(?int $maxDuplicationsPerMonth): static
    {
        $this->maxDuplicationsPerMonth = $maxDuplicationsPerMonth;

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

    public function getOption1(): ?string
    {
        return $this->option1;
    }

    public function setOption1(?string $option1): static
    {
        $this->option1 = $option1;

        return $this;
    }

    public function getOption2(): ?string
    {
        return $this->option2;
    }

    public function setOption2(?string $option2): static
    {
        $this->option2 = $option2;

        return $this;
    }

    public function getOption3(): ?string
    {
        return $this->option3;
    }

    public function setOption3(?string $option3): static
    {
        $this->option3 = $option3;

        return $this;
    }

    public function getOption4(): ?string
    {
        return $this->option4;
    }

    public function setOption4(?string $option4): static
    {
        $this->option4 = $option4;

        return $this;
    }

    public function getOption5(): ?string
    {
        return $this->option5;
    }

    public function setOption5(?string $option5): static
    {
        $this->option5 = $option5;

        return $this;
    }

    public function getOption6(): ?string
    {
        return $this->option6;
    }

    public function setOption6(?string $option6): static
    {
        $this->option6 = $option6;

        return $this;
    }

    public function getOption7(): ?string
    {
        return $this->option7;
    }

    public function setOption7(?string $option7): static
    {
        $this->option7 = $option7;

        return $this;
    }

    public function getOption8(): ?string
    {
        return $this->option8;
    }

    public function setOption8(?string $option8): static
    {
        $this->option8 = $option8;

        return $this;
    }

    public function getOption9(): ?string
    {
        return $this->option9;
    }

    public function setOption9(?string $option9): static
    {
        $this->option9 = $option9;

        return $this;
    }

    public function getOption10(): ?string
    {
        return $this->option10;
    }

    public function setOption10(?string $option10): static
    {
        $this->option10 = $option10;

        return $this;
    }

    /**
     * Récupère les 4 premières options non nulles avec leurs icônes.
     *
     * @return array<int, array{icon: string, text: string}>
     */
    public function getMainOptions(): array
    {
        $options = [];
        $allOptions = [
            $this->option1,
            $this->option2,
            $this->option3,
            $this->option4,
            $this->option5,
            $this->option6,
            $this->option7,
            $this->option8,
            $this->option9,
            $this->option10,
        ];

        foreach ($allOptions as $option) {
            if ($option && !empty(trim($option)) && count($options) < 6) {
                $icon = $this->getIconForOption($option);
                $options[] = [
                    'icon' => $icon,
                    'text' => $option,
                ];
            }
        }

        return $options;
    }

    /**
     * Détermine l'icône appropriée selon le contenu de l'option.
     */
    private function getIconForOption(string $option): string
    {
        $optionLower = strtolower($option);

        if (str_contains($optionLower, 'membre')) {
            return 'fas fa-users';
        }
        if (str_contains($optionLower, 'budget')) {
            return 'fas fa-chart-line';
        }
        if (str_contains($optionLower, 'culte')) {
            return 'fas fa-church';
        }
        if (str_contains($optionLower, 'rendez-vous')) {
            return 'fas fa-calendar-alt';
        }
        if (str_contains($optionLower, 'département')) {
            return 'fas fa-users-cog';
        }
        if (str_contains($optionLower, 'stockage') || str_contains($optionLower, 'données') || str_contains($optionLower, 'go')) {
            return 'fas fa-database';
        }
        if (str_contains($optionLower, 'multi') || str_contains($optionLower, 'église')) {
            return 'fas fa-church';
        }

        return 'fas fa-check';
    }

    /**
     * Détermine si c'est un abonnement annuel.
     */
    public function isAnnual(): bool
    {
        return str_contains(strtolower($this->name ?? ''), 'annuel');
    }
}
