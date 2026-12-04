<?php

namespace App\Form;

use App\Entity\Member;
use App\Entity\Subscription;
use App\Entity\SubscriptionPlan;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SubscriptionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startDate')
            ->add('endDate')
            ->add('status')
            ->add('paymentStatus')
            ->add('subscriber', EntityType::class, [
                'class' => Member::class,
                'choice_label' => 'id',
            ])
            ->add('subscriptionplan', EntityType::class, [
                'class' => SubscriptionPlan::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Subscription::class,
        ]);
    }
}
