<?php

namespace App\Entity;

use App\Repository\ExerciseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExerciseRepository::class)]
class Exercise
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 255)]
    private ?string $muscleGroup = null;

    #[ORM\Column(length: 255)]
    private ?string $difficultyLevel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $demonstrationImage = null;

    /**
     * @var Collection<int, ProgramExercise>
     */
    #[ORM\OneToMany(targetEntity: ProgramExercise::class, mappedBy: 'exercise')]
    private Collection $programExercises;

    public function __construct()
    {
        $this->programExercises = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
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

    public function getMuscleGroup(): ?string
    {
        return $this->muscleGroup;
    }

    public function setMuscleGroup(string $muscleGroup): static
    {
        $this->muscleGroup = $muscleGroup;

        return $this;
    }

    public function getDifficultyLevel(): ?string
    {
        return $this->difficultyLevel;
    }

    public function setDifficultyLevel(string $difficultyLevel): static
    {
        $this->difficultyLevel = $difficultyLevel;

        return $this;
    }

    public function getDemonstrationImage(): ?string
    {
        return $this->demonstrationImage;
    }

    public function setDemonstrationImage(?string $demonstrationImage): static
    {
        $this->demonstrationImage = $demonstrationImage;

        return $this;
    }

    /**
     * @return Collection<int, ProgramExercise>
     */
    public function getProgramExercises(): Collection
    {
        return $this->programExercises;
    }

    public function addProgramExercise(ProgramExercise $programExercise): static
    {
        if (!$this->programExercises->contains($programExercise)) {
            $this->programExercises->add($programExercise);
            $programExercise->setExercise($this);
        }

        return $this;
    }

    public function removeProgramExercise(ProgramExercise $programExercise): static
    {
        if ($this->programExercises->removeElement($programExercise)) {
            // set the owning side to null (unless already changed)
            if ($programExercise->getExercise() === $this) {
                $programExercise->setExercise(null);
            }
        }

        return $this;
    }
}
