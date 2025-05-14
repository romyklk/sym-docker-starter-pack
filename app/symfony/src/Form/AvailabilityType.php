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
                    'placeholder' => 'app.availability.form.placeholder.full_name',
                    'class' => 'form-control',
                    'autocomplete' => 'name',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.availability.form.validation.full_name.required']),
                ],
                'required' => true,
            ])
            ->add('color', ColorType::class, [
                'label' => 'app.availability.form.label.color',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.color',
                    'class' => 'form-control',
                    'autocomplete' => 'color',
                ],
                'required' => false,
                'data' => '#800080', // Default color
            ])
            ->add('maxMeeting', NumberType::class, [
                'label' => 'app.availability.form.label.max_meeting',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.people',
                    'class' => 'form-control',
                    'autocomplete' => 'max-meeting',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.availability.max_meeting.required']),
                ],
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.availability.form.label.description',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.description',
                    'class' => 'form-control',
                    'autocomplete' => 'description',
                ],
                'required' => false,
            ]);

        // Configuration des champs de date en fonction du mode (création ou édition)
        $dateStartOptions = [
            'widget' => 'single_text',
            'label' => 'app.availability.form.label.date_start',
            'attr' => [
                'placeholder' => 'app.availability.form.placeholder.date_start',
                'class' => 'form-control',
                'autocomplete' => 'date-start',
            ],
            'constraints' => [
                new NotBlank(['message' => 'app.availability.form.validation.date_start.required']),
            ],
            'required' => true,
        ];

        $dateEndOptions = [
            'widget' => 'single_text',
            'label' => 'app.availability.form.label.date_end',
            'attr' => [
                'placeholder' => 'app.availability.form.placeholder.date_end',
                'class' => 'form-control',
                'autocomplete' => 'date-end',
            ],
            'constraints' => [
                new NotBlank(['message' => 'app.availability.form.validation.date_end.required']),
                new GreaterThanOrEqual([
                    'propertyPath' => 'parent.all[dateStart].data',
                    'message' => 'app.availability.form.validation.date_parent_start.required',
                ]),
            ],
            'required' => true,
        ];

        // Ajouter les contraintes spécifiques au mode création
        if (!$isEditMode) {
            $dateStartOptions['attr']['min'] = (new \DateTime())->format('Y-m-d\TH:i');
            $dateStartOptions['constraints'][] = new GreaterThanOrEqual([
                'value' => $now,
                'message' => 'app.availability.form.validation.date_parent_end.required',
            ]);

            $dateEndOptions['attr']['min'] = (new \DateTime())->format('Y-m-d\TH:i');
        }

        $builder
            ->add('dateStart', DateTimeType::class, $dateStartOptions)
            ->add('dateEnd', DateTimeType::class, $dateEndOptions);
    }
}
