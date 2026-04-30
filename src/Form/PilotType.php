<?php

namespace App\Form;

use App\Entity\Pilot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;


class PilotType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Full Name',
                'attr' => ['placeholder' => 'ex: Max Verstappen']
            ])
            ->add('team', TextType::class, [
                'label' => 'Team Name',
                'attr' => ['readonly' => true] 
            ])
            ->add('driver_number', TextType::class, [
                'label' => 'Racing Number'
            ])
            ->add('nationality', TextType::class, [
                'label' => 'Nationality (ex: fr, gb, nl)'
            ])
            ->add('team_color', ColorType::class, [
                'label' => 'Team Color'
            ])
            ->add('photo', FileType::class, [
                'label' => 'Driver Portrait (PNG/JPG/AVIF)',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/avif',],
                        'mimeTypesMessage' => 'Please upload a valid JPG, PNG or AVIF image',
                    ])
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Pilot::class,
        ]);
    }
}