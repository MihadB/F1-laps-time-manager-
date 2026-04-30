<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType; // Import nécessaire
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'label' => "User Name",
                'attr' => ['class' => 'form-control']
            ])
            ->add('email', EmailType::class, [
                'label' => "Email",
                'attr' => ['class' => 'form-control']
            ])
            ->add('team', ChoiceType::class, [
                'label' => "Choose your F1 Team",
                'choices'  => [
                    'Red Bull Racing' => 'Red Bull Racing',
                    'Mercedes-AMG' => 'Mercedes-AMG',
                    'Scuderia Ferrari' => 'Ferrari',
                    'McLaren' => 'McLaren',
                    'Aston Martin' => 'Aston Martin',
                    'Alpine' => 'Alpine',
                    'Williams Racing' => 'Williams Racing',
                    'Racing Bulls' => 'Racing Bulls',
                    'Kick Sauber' => ' Kick Sauber',
                    'Haas F1 Team' => 'Haas F1 Team',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('role', ChoiceType::class, [ 
                'label' => "Your position within the team",
                'choices'  => [
                    'Team Manager' => 'Manager',
                    'Ingénieur de Piste' => 'Engineer',
                    'Analyste Performance' => 'Performance Analyst',
                    'Directeur Technique' => 'Technical Director',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class, 
                'mapped' => false,
                'invalid_message' => 'both passwords must match',
                'options' => ['attr' => ['class' => 'form-control']],
                'required' => true,
                'first_options'  => ['label' => 'password'],
                'second_options' => ['label' => 'Confirm the password'],
          ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}