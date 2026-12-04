<?php

namespace App\Entity;

use App\Repository\NutritionistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NutritionistRepository::class)]
class Nutritionist extends User
{
   

    #[ORM\Column(length: 255)]
    private ?string $specialization = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $biography = null;

    /**
     * @var Collection<int, NutritionPlan>
     */
    #[ORM\OneToMany(targetEntity: NutritionPlan::class, mappedBy: 'nutritionist')]
    private Collection $nutritionPlans;

    public function __construct()
    {
        $this->nutritionPlans = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSpecialization(): ?string
    {
        return $this->specialization;
    }

    public function setSpecialization(string $specialization): static
    {
        $this->specialization = $specialization;

        return $this;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function setBiography(string $biography): static
    {
        $this->biography = $biography;

        return $this;
    }

    /**
     * @return Collection<int, NutritionPlan>
     */
    public function getNutritionPlans(): Collection
    {
        return $this->nutritionPlans;
    }

    public function addNutritionPlan(NutritionPlan $nutritionPlan): static
    {
        if (!$this->nutritionPlans->contains($nutritionPlan)) {
            $this->nutritionPlans->add($nutritionPlan);
            $nutritionPlan->setNutritionist($this);
        }

        return $this;
    }

    public function removeNutritionPlan(NutritionPlan $nutritionPlan): static
    {
        if ($this->nutritionPlans->removeElement($nutritionPlan)) {
            // set the owning side to null (unless already changed)
            if ($nutritionPlan->getNutritionist() === $this) {
                $nutritionPlan->setNutritionist(null);
            }
        }

        return $this;
    }
}
