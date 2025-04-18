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

class AvailabilityType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Availability::class,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.availability.form.name',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.name',
                    'class' => 'form-control',
                    'autocomplete' => 'name',
                ],
            ])
            ->add('color', ColorType::class, [
                'label' => 'app.availability.form.color',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.color',
                    'class' => 'form-control',
                    'autocomplete' => 'color',
                ],
            ])
            ->add('maxMeeting', NumberType::class, [
                'label' => 'app.availability.form.max_meeting',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.max_meeting',
                    'class' => 'form-control',
                    'autocomplete' => 'max-meeting',
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.availability.form.description',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.description',
                    'class' => 'form-control',
                    'autocomplete' => 'description',
                ],
            ])
            ->add('dateStart', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'app.availability.form.date_start',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.date_start',
                    'class' => 'form-control',
                    'autocomplete' => 'date-start',
                ],
            ])
            ->add('dateEnd', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'app.availability.form.date_end',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.date_end',
                    'class' => 'form-control',
                    'autocomplete' => 'date-end',
                ],
            ])
        ;
    }
}
