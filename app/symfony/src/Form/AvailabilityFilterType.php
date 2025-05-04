<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AvailabilityFilterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'required' => false,
                'choices' => [
                    'Tous' => 'all',
                    'Actif' => 'active',
                    'À venir' => 'upcoming',
                    'Passé' => 'past',
                ],
                'attr' => [
                    'class' => 'form-select availability__filter-select',
                ],
            ])
            ->add('dateFrom', DateType::class, [
                'label' => 'Du',
                'required' => false,
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control availability__filter-date',
                ],
            ])
            ->add('dateTo', DateType::class, [
                'label' => 'Au',
                'required' => false,
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control availability__filter-date',
                ],
            ])
            ->add('filterBy', ChoiceType::class, [
                'label' => 'Trier par',
                'required' => false,
                'choices' => [
                    'Nom (A-Z)' => 'name_asc',
                    'Nom (Z-A)' => 'name_desc',
                    'Date (plus anciennes)' => 'dateStart_asc',
                    'Date (plus récentes)' => 'dateStart_desc',
                    'Capacité (croissant)' => 'maxMeeting_asc',
                    'Capacité (décroissant)' => 'maxMeeting_desc',
                ],
                'attr' => [
                    'class' => 'form-select availability__filter-select',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'method' => 'GET',
            'csrf_protection' => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
