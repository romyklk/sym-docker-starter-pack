<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\ProgrammeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProgrammeRepository::class)]
class Programme
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?int $number = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $eventDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    /**
     * @var Collection<int, Donation>
     */
    #[ORM\ManyToMany(targetEntity: Donation::class, inversedBy: 'programmes')]
    private Collection $donation;

    /**
     * @var Collection<int, CountAttendance>
     */
    #[ORM\OneToMany(targetEntity: CountAttendance::class, mappedBy: 'programme')]
    private Collection $countAttendances;

    /**
     * @var Collection<int, StorieEvent>
     */
    #[ORM\OneToMany(targetEntity: StorieEvent::class, mappedBy: 'programme')]
    private Collection $storieEvents;

    public function __construct()
    {
        $this->donation = new ArrayCollection();
        $this->countAttendances = new ArrayCollection();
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

    public function getNumber(): ?int
    {
        return $this->number;
    }

    public function setNumber(?int $number): static
    {
        $this->number = $number;

        return $this;
    }

    public function getEventDate(): ?\DateTimeImmutable
    {
        return $this->eventDate;
    }

    public function setEventDate(\DateTimeImmutable $eventDate): static
    {
        $this->eventDate = $eventDate;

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
     * @return Collection<int, Donation>
     */
    public function getDonation(): Collection
    {
        return $this->donation;
    }

    public function addDonation(Donation $donation): static
    {
        if (!$this->donation->contains($donation)) {
            $this->donation->add($donation);
        }

        return $this;
    }

    public function removeDonation(Donation $donation): static
    {
        $this->donation->removeElement($donation);

        return $this;
    }

    /**
     * @return Collection<int, CountAttendance>
     */
    public function getCountAttendances(): Collection
    {
        return $this->countAttendances;
    }

    public function addCountAttendance(CountAttendance $countAttendance): static
    {
        if (!$this->countAttendances->contains($countAttendance)) {
            $this->countAttendances->add($countAttendance);
            $countAttendance->setProgramme($this);
        }

        return $this;
    }

    public function removeCountAttendance(CountAttendance $countAttendance): static
    {
        if ($this->countAttendances->removeElement($countAttendance)) {
            // set the owning side to null (unless already changed)
            if ($countAttendance->getProgramme() === $this) {
                $countAttendance->setProgramme(null);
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
            $storieEvent->setProgramme($this);
        }

        return $this;
    }

    public function removeStorieEvent(StorieEvent $storieEvent): static
    {
        if ($this->storieEvents->removeElement($storieEvent)) {
            // set the owning side to null (unless already changed)
            if ($storieEvent->getProgramme() === $this) {
                $storieEvent->setProgramme(null);
            }
        }

        return $this;
    }
}
