<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\CountAttendanceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CountAttendanceRepository::class)]
class CountAttendance
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(nullable: true)]
    private ?int $manuelMaleCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $manuelWomanCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $qrMaleCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $qrWomanCount = null;

    #[ORM\ManyToOne(inversedBy: 'countAttendances')]
    private ?Programme $programme = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getManuelMaleCount(): ?int
    {
        return $this->manuelMaleCount;
    }

    public function setManuelMaleCount(?int $manuelMaleCount): static
    {
        $this->manuelMaleCount = $manuelMaleCount;

        return $this;
    }

    public function getManuelWomanCount(): ?int
    {
        return $this->manuelWomanCount;
    }

    public function setManuelWomanCount(?int $manuelWomanCount): static
    {
        $this->manuelWomanCount = $manuelWomanCount;

        return $this;
    }

    public function getQrMaleCount(): ?int
    {
        return $this->qrMaleCount;
    }

    public function setQrMaleCount(?int $qrMaleCount): static
    {
        $this->qrMaleCount = $qrMaleCount;

        return $this;
    }

    public function getQrWomanCount(): ?int
    {
        return $this->qrWomanCount;
    }

    public function setQrWomanCount(?int $qrWomanCount): static
    {
        $this->qrWomanCount = $qrWomanCount;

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
}
