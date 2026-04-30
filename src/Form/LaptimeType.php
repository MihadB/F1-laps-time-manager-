<?php

namespace App\Form;

use App\Entity\Laptime;
use App\Entity\Pilot;
use App\Entity\Session;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType; 
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class LaptimeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

             ->add('pilot', EntityType::class, [
                'class' => Pilot::class,
                'choice_label' => 'name',
                'label' => 'Driver',
                'attr' => ['class' => 'form-select'],
                'query_builder' => function (\App\Repository\PilotRepository $er) {
                    return $er->createQueryBuilder('p')
            ->orderBy('p.name', 'ASC');
                },
         ])
            
            ->add('lap_number', IntegerType::class, [
                'label' => 'Lap Number',
                'attr' => ['class' => 'form-control']
            ])
            ->add('type_compound', ChoiceType::class, [
                'label' => 'Tires Type',
                'choices' => [
                    'Soft (Rouge)' => 'Soft',
                    'Medium (Jaune)' => 'Medium',
                    'Hard (Blanc)' => 'Hard',
                    'Intermédiaire (Vert)' => 'Inter',
                    'Wet (Bleu)' => 'Wet',
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('sector1', TextType::class, [
                'label' => 'Sector 1',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le S1 est obligatoire']), 
       ],
                'attr' => ['class' => 'form-control']
            ])
            ->add('sector2', TextType::class, [
                'label' => 'Sector 2',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le S2 est obligatoire']),
                ],
                'attr' => ['class' => 'form-control']
            ])
            ->add('sector3', TextType::class, [
                'label' => 'Sector 3',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Le S3 est obligatoire']),
          ],
                'attr' => ['class' => 'form-control']
            ])

            ->add('time', TextType::class, [
                'label' => 'Time',
                'attr' => [
                    'placeholder' => 'M:SS.mmm', 
                    'class' => 'form-control'
                ]
            ])
            
            ->add('is_valid', CheckboxType::class, [
                'label' => 'valid lap ?',
                'required' => false,
                'attr' => ['class' => 'form-check-input'],
                'row_attr' => ['class' => 'form-check form-switch mb-3 ms-3']
            ])
           
            ->add('session', EntityType::class, [
                'class' => Session::class,
                'choice_label' => 'id',
                'attr' => ['style' => 'display:none;'], 
                'label' => false
          ]);
        }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Laptime::class,
        ]);
    }
}