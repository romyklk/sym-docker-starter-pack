<?php

namespace App\Form;

use App\Enum\RecurrenceTypeEnum;
use App\Enum\SelectModeEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DuplicateWorshipType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Section 1: Mode de sélection
            ->add('selectionMode', ChoiceType::class, [
                'label' => 'worship.selection_mode.title',
                'choices' => SelectModeEnum::getChoices(),
                'expanded' => true,
                'multiple' => false,
                'data' => SelectModeEnum::MANUAL->value,
                'attr' => [
                    'class' => 'selection-mode',
                ],
            ])

            // Section 2: Sélection manuelle de dates
            ->add('selectedDates', HiddenType::class, [
                'label' => false,
                'required' => false,
                'attr' => [
                    'id' => 'selected-dates',
                ],
            ])

            // Section 3: Récurrence
            ->add('recurrenceType', ChoiceType::class, [
                'label' => 'worship.recurrence.type.label',
                'choices' => RecurrenceTypeEnum::getChoices(),
                'placeholder' => 'worship.recurrence.type.placeholder',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                ],
            ])

            ->add('recurrenceDay', ChoiceType::class, [
                'label' => 'worship.recurrence.day.label',
                'choices' => [
                    'worship.weekday.monday' => 1,
                    'worship.weekday.tuesday' => 2,
                    'worship.weekday.wednesday' => 3,
                    'worship.weekday.thursday' => 4,
                    'worship.weekday.friday' => 5,
                    'worship.weekday.saturday' => 6,
                    'worship.weekday.sunday' => 0,
                ],
                'placeholder' => 'worship.recurrence.day.placeholder',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                ],
            ])

            ->add('recurrenceStartDate', DateType::class, [
                'label' => 'worship.recurrence.dates.start_label',
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'html5' => true,
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                    'min' => (new \DateTime())->format('Y-m-d'),
                    'max' => (new \DateTime('+6 months'))->format('Y-m-d'),
                ],
            ])

            ->add('recurrenceEndDate', DateType::class, [
                'label' => 'worship.recurrence.dates.end_label',
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'html5' => true,
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                    'min' => (new \DateTime())->format('Y-m-d'),
                    'max' => (new \DateTime('+6 months'))->format('Y-m-d'),
                ],
            ])

            // Section 4: Gestion des horaires
            ->add('keepOriginalTimes', CheckboxType::class, [
                'label' => 'worship.time_configuration.keep_original',
                'required' => false,
                'data' => true,
                'attr' => [
                    'class' => 'time-option',
                ],
            ])

            ->add('newStartTime', TimeType::class, [
                'label' => 'worship.time_configuration.new_start_time',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'new-time-field',
                    'disabled' => true,
                ],
            ])

            ->add('newEndTime', TimeType::class, [
                'label' => 'worship.time_configuration.new_end_time',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'new-time-field',
                    'disabled' => true,
                ],
            ])

            // Section 5: Options spécifiques worship
            ->add('duplicateInvites', CheckboxType::class, [
                'label' => 'worship.duplicate_options.invites',
                'required' => false,
                'data' => false,
                'attr' => [
                    'class' => 'worship-option',
                ],
            ])

            ->add('duplicatePhotos', CheckboxType::class, [
                'label' => 'worship.duplicate_options.photos',
                'required' => false,
                'data' => false,
                'attr' => [
                    'class' => 'worship-option',
                ],
            ])

            // Boutons d'action - commenté temporairement pour debug
            /*->add('duplicate', SubmitType::class, [
                'label' => 'worship.duplicate.button',
                'attr' => [
                    'class' => 'btn btn-primary',
                ],
            ])*/;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'duplicate_worship_form',
            'translation_domain' => 'worship',
            'validation_groups' => function ($form) {
                $data = $form->getData();
                if ($data && isset($data['selectionMode']) && 'manual' === $data['selectionMode']) {
                    return ['Default', 'manual'];
                }

                return ['Default', 'recurrence'];
            },
        ]);
    }
}
