<?php

namespace App\Entity;

use App\Repository\ProgramExerciseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProgramExerciseRepository::class)]
class ProgramExercise
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $sets = null;

    #[ORM\Column]
    private ?int $repetitions = null;

    #[ORM\Column]
    private ?int $duration = null;

    #[ORM\Column]
    private ?int $restDuration = null;

    #[ORM\Column]
    private ?int $exerciseOrder = null;

    #[ORM\ManyToOne(inversedBy: 'programExercises')]
    #[ORM\JoinColumn(nullable: false)]
    private ?FitnessProgram $fitnessprogram = null;

    #[ORM\ManyToOne(inversedBy: 'programExercises')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Exercise $exercise = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getSets(): ?int
    {
        return $this->sets;
    }

    public function setSets(int $sets): static
    {
        $this->sets = $sets;

        return $this;
    }

    public function getRepetitions(): ?int
    {
        return $this->repetitions;
    }

    public function setRepetitions(int $repetitions): static
    {
        $this->repetitions = $repetitions;

        return $this;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getRestDuration(): ?int
    {
        return $this->restDuration;
    }

    public function setRestDuration(int $restDuration): static
    {
        $this->restDuration = $restDuration;

        return $this;
    }

    public function getExerciseOrder(): ?int
    {
        return $this->exerciseOrder;
    }

    public function setExerciseOrder(int $exerciseOrder): static
    {
        $this->exerciseOrder = $exerciseOrder;

        return $this;
    }

    public function getFitnessprogram(): ?FitnessProgram
    {
        return $this->fitnessprogram;
    }

    public function setFitnessprogram(?FitnessProgram $fitnessprogram): static
    {
        $this->fitnessprogram = $fitnessprogram;

        return $this;
    }

    public function getExercise(): ?Exercise
    {
        return $this->exercise;
    }

    public function setExercise(?Exercise $exercise): static
    {
        $this->exercise = $exercise;

        return $this;
    }
}
