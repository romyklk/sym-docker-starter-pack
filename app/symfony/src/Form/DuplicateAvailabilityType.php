<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use App\Enum\SelectModeEnum;
use App\Enum\RecurrenceTypeEnum;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class DuplicateAvailabilityType extends AbstractType
{
    public function __construct(
        private readonly TranslatorInterface $translator,
    ) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Section 1: Mode de sélection
            ->add('selectionMode', ChoiceType::class, [
                'label' => 'availability.selection_mode.title',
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
                'label' => 'availability.recurrence.type.label',
                'choices' => RecurrenceTypeEnum::getChoices(),
                'placeholder' => 'availability.recurrence.type.placeholder',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                ],
            ])

            ->add('recurrenceDay', ChoiceType::class, [
                'label' => 'availability.recurrence.day.label',
                'choices' => [
                    'availability.weekday.monday' => 1,
                    'availability.weekday.tuesday' => 2,
                    'availability.weekday.wednesday' => 3,
                    'availability.weekday.thursday' => 4,
                    'availability.weekday.friday' => 5,
                    'availability.weekday.saturday' => 6,
                    'availability.weekday.sunday' => 0,
                ],
                'placeholder' => 'availability.recurrence.day.placeholder',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                ],
            ])

            ->add('recurrenceStartDate', DateType::class, [
                'label' => 'availability.recurrence.dates.start_label',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                    'min' => (new \DateTime())->format('Y-m-d'),
                    'max' => (new \DateTime('+6 months'))->format('Y-m-d'),
                ],
            ])

            ->add('recurrenceEndDate', DateType::class, [
                'label' => 'availability.recurrence.dates.end_label',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'recurrence-field',
                    'min' => (new \DateTime())->format('Y-m-d'),
                    'max' => (new \DateTime('+6 months'))->format('Y-m-d'),
                ],
            ])

            // Section 4: Gestion des horaires
            ->add('keepOriginalTimes', CheckboxType::class, [
                'label' => 'availability.time_configuration.keep_original',
                'required' => false,
                'data' => true,
                'attr' => [
                    'class' => 'time-option',
                ],
            ])

            ->add('newStartTime', TimeType::class, [
                'label' => 'availability.time_configuration.new_start_time',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'new-time-field',
                    'disabled' => true,
                ],
            ])

            ->add('newEndTime', TimeType::class, [
                'label' => 'availability.time_configuration.new_end_time',
                'widget' => 'single_text',
                'required' => false,
                'attr' => [
                    'class' => 'new-time-field',
                    'disabled' => true,
                ],
            ])

            // Boutons d'action
            ->add('duplicate', SubmitType::class, [
                'label' => 'availability.duplicate.button',
                'attr' => [
                    'class' => 'btn btn-primary',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'duplicate_availability_form',
            'translation_domain' => 'availability',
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
