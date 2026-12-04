<?php

namespace App\Entity;

use App\Repository\ReviewRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReviewRepository::class)]
class Review
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $rating = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $comment = null;

    #[ORM\Column]
    private ?\DateTime $reviewdate = null;

    #[ORM\ManyToOne(inversedBy: 'reviews')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Member $author = null;

    #[ORM\ManyToOne(inversedBy: 'reviews')]
    private ?FitnessProgram $fitnessprogram = null;

    #[ORM\ManyToOne(inversedBy: 'reviews')]
    private ?TrainingSession $trainingsession = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }

    public function getReviewdate(): ?\DateTime
    {
        return $this->reviewdate;
    }

    public function setReviewdate(\DateTime $reviewdate): static
    {
        $this->reviewdate = $reviewdate;

        return $this;
    }

    public function getAuthor(): ?Member
    {
        return $this->author;
    }

    public function setAuthor(?Member $author): static
    {
        $this->author = $author;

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

    public function getTrainingsession(): ?TrainingSession
    {
        return $this->trainingsession;
    }

    public function setTrainingsession(?TrainingSession $trainingsession): static
    {
        $this->trainingsession = $trainingsession;

        return $this;
    }
}
