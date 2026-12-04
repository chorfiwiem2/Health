<?php

namespace App\Form;

use App\Entity\FitnessProgram;
use App\Entity\Member;
use App\Entity\Review;
use App\Entity\TrainingSession;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating')
            ->add('comment')
            ->add('reviewdate')
            ->add('author', EntityType::class, [
                'class' => Member::class,
                'choice_label' => 'id',
            ])
            ->add('fitnessprogram', EntityType::class, [
                'class' => FitnessProgram::class,
                'choice_label' => 'id',
            ])
            ->add('trainingsession', EntityType::class, [
                'class' => TrainingSession::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
