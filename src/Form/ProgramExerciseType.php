<?php

namespace App\Form;

use App\Entity\Exercise;
use App\Entity\FitnessProgram;
use App\Entity\ProgramExercise;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProgramExerciseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sets')
            ->add('repetitions')
            ->add('duration')
            ->add('restDuration')
            ->add('exerciseOrder')
            ->add('fitnessprogram', EntityType::class, [
                'class' => FitnessProgram::class,
                'choice_label' => 'id',
            ])
            ->add('exercise', EntityType::class, [
                'class' => Exercise::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProgramExercise::class,
        ]);
    }
}
