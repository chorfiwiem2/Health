<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\FitnessProgram;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class FitnessProgramType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('duration')
            ->add('imageFile', FileType::class, [
                'label' => 'Image du programme',
                'mapped' => false, // ⚠️ TRÈS IMPORTANT : le champ n'est pas dans la BDD directement
                'required' => false,
            ])
        
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FitnessProgram::class,
        ]);
    }
}
