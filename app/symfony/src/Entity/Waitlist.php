<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\WaitlistRepository;
use App\Entity\Traits\TimestampableTrait;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;

#[Auditable]
#[ORM\Entity(repositoryClass: WaitlistRepository::class)]
class Waitlist
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }
}
