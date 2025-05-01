<?php

namespace App\Form;

use App\Entity\Availability;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;

class AvailabilityType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Availability::class,
            'is_edit_mode' => false,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'availability_form',
        ]);

        $resolver->setAllowedTypes('is_edit_mode', 'bool');
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $now = new \DateTimeImmutable();
        $isEditMode = $options['is_edit_mode'];

        $builder
            ->add('name', TextType::class, [
                'label' => 'app.availability.form.name',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.name',
                    'class' => 'form-control',
                    'autocomplete' => 'name',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Le nom est obligatoire']),
                ],
                'required' => true,
            ])
            ->add('color', ColorType::class, [
                'label' => 'app.availability.form.color',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.color',
                    'class' => 'form-control',
                    'autocomplete' => 'color',
                ],
                'required' => false,
                'data' => '#800080', // Default color
            ])
            ->add('maxMeeting', NumberType::class, [
                'label' => 'app.availability.form.max_meeting',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.max_meeting',
                    'class' => 'form-control',
                    'autocomplete' => 'max-meeting',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Le nombre maximum de réunions est obligatoire']),
                ],
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.availability.form.description',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.description',
                    'class' => 'form-control',
                    'autocomplete' => 'description',
                ],
                'required' => false,
            ]);

        // Configuration des champs de date en fonction du mode (création ou édition)
        $dateStartOptions = [
            'widget' => 'single_text',
            'label' => 'app.availability.form.date_start',
            'attr' => [
                'placeholder' => 'app.availability.placeholder.date_start',
                'class' => 'form-control',
                'autocomplete' => 'date-start',
            ],
            'constraints' => [
                new NotBlank(['message' => 'La date de début est obligatoire']),
            ],
            'required' => true,
        ];

        $dateEndOptions = [
            'widget' => 'single_text',
            'label' => 'app.availability.form.date_end',
            'attr' => [
                'placeholder' => 'app.availability.placeholder.date_end',
                'class' => 'form-control',
                'autocomplete' => 'date-end',
            ],
            'constraints' => [
                new NotBlank(['message' => 'La date de fin est obligatoire']),
                new GreaterThanOrEqual([
                    'propertyPath' => 'parent.all[dateStart].data',
                    'message' => 'La date de fin ne peut pas être antérieure à la date de début',
                ]),
            ],
            'required' => true,
        ];

        // Ajouter les contraintes spécifiques au mode création
        if (!$isEditMode) {
            $dateStartOptions['attr']['min'] = (new \DateTime())->format('Y-m-d\TH:i');
            $dateStartOptions['constraints'][] = new GreaterThanOrEqual([
                'value' => $now,
                'message' => 'La date de début ne peut pas être antérieure à maintenant',
            ]);

            $dateEndOptions['attr']['min'] = (new \DateTime())->format('Y-m-d\TH:i');
        }

        $builder
            ->add('dateStart', DateTimeType::class, $dateStartOptions)
            ->add('dateEnd', DateTimeType::class, $dateEndOptions);
    }
}
