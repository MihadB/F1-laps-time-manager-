<?php

namespace App\Form;

use App\Entity\Session;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SessionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('circuit', TextType::class, ['attr' => ['class' => 'form-control']])
            ->add('type', ChoiceType::class, [
                'choices' => ['Qualification' => 'Qualifying', 'Course' => 'Race', 'Essais Libres' => 'Practice'],
                'attr' => ['class' => 'form-select']
            ])
            ->add('session_date', DateTimeType::class, [
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control']
            ])
            ->add('weather', ChoiceType::class, [
                'choices' => ['Ensoleillé' => 'Sunny', 'Nuageux' => 'Cloudy', 'Pluie' => 'Rainy'],
                'attr' => ['class' => 'form-select']
            ])
            ->add('is_active', CheckboxType::class, [
                'required' => false, 
                'attr' => ['class' => 'form-check-input']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Session::class]);
    }
}