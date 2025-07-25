<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\ViewerRepository;
use DH\Auditor\Provider\Doctrine\Auditing\Annotation\Auditable;
use Doctrine\ORM\Mapping as ORM;

#[Auditable]
#[ORM\Entity(repositoryClass: ViewerRepository::class)]
class Viewer
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'viewers')]
    private ?Post $post = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ipAddress = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $viewerAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPost(): ?Post
    {
        return $this->post;
    }

    public function setPost(?Post $post): static
    {
        $this->post = $post;

        return $this;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): static
    {
        $this->ipAddress = $ipAddress;

        return $this;
    }

    public function getViewerAt(): ?\DateTimeImmutable
    {
        return $this->viewerAt;
    }

    public function setViewerAt(\DateTimeImmutable $viewerAt): static
    {
        $this->viewerAt = $viewerAt;

        return $this;
    }
}
