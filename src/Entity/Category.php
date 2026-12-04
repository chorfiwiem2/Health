<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    /**
     * @var Collection<int, FitnessProgram>
     */
    #[ORM\OneToMany(targetEntity: FitnessProgram::class, mappedBy: 'category')]
    private Collection $fitnessPrograms;

    public function __construct()
    {
        $this->fitnessPrograms = new ArrayCollection();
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

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, FitnessProgram>
     */
    public function getFitnessPrograms(): Collection
    {
        return $this->fitnessPrograms;
    }

    public function addFitnessProgram(FitnessProgram $fitnessProgram): static
    {
        if (!$this->fitnessPrograms->contains($fitnessProgram)) {
            $this->fitnessPrograms->add($fitnessProgram);
            $fitnessProgram->setCategory($this);
        }

        return $this;
    }

    public function removeFitnessProgram(FitnessProgram $fitnessProgram): static
    {
        if ($this->fitnessPrograms->removeElement($fitnessProgram)) {
            // set the owning side to null (unless already changed)
            if ($fitnessProgram->getCategory() === $this) {
                $fitnessProgram->setCategory(null);
            }
        }

        return $this;
    }
}
