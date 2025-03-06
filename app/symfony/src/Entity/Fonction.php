<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\FonctionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FonctionRepository::class)]
class Fonction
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
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'fonction')]
    private Collection $users;

    /**
     * @var Collection<int, CategoryFonction>
     */
    #[ORM\OneToMany(targetEntity: CategoryFonction::class, mappedBy: 'fonction')]
    private Collection $categoryFonctions;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->categoryFonctions = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->name;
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
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setFonction($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getFonction() === $this) {
                $user->setFonction(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CategoryFonction>
     */
    public function getCategoryFonctions(): Collection
    {
        return $this->categoryFonctions;
    }

    public function addCategoryFonction(CategoryFonction $categoryFonction): static
    {
        if (!$this->categoryFonctions->contains($categoryFonction)) {
            $this->categoryFonctions->add($categoryFonction);
            $categoryFonction->setFonction($this);
        }

        return $this;
    }

    public function removeCategoryFonction(CategoryFonction $categoryFonction): static
    {
        if ($this->categoryFonctions->removeElement($categoryFonction)) {
            // set the owning side to null (unless already changed)
            if ($categoryFonction->getFonction() === $this) {
                $categoryFonction->setFonction(null);
            }
        }

        return $this;
    }
}
