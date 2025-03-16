<?php

namespace App\Form;

use App\Entity\Worship;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WorshipType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Worship::class,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'form.worship.name',
                'required' => true,
            ])
            ->add('subtitle', TextType::class, [
                'label' => 'form.worship.subtitle',
                'required' => true,
            ])
            ->add('startDate', DateTimeType::class, [
                'label' => 'form.worship.startDate',
                'widget' => 'single_text',
            ])
            ->add('endDate', DateTimeType::class, [
                'label' => 'form.worship.endDate',
                'widget' => 'single_text',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'form.worship.description',
                'required' => false,
            ])
            ->add('theme', TextType::class, [
                'label' => 'form.worship.theme',
                'required' => false,
            ])
            ->add('subtheme', TextType::class, [
                'label' => 'form.worship.subtheme',
                'required' => false,
            ])
            ->add('speaker', TextType::class, [
                'label' => 'form.worship.speaker',
                'required' => false,
            ])
            ->add('leader', TextType::class, [
                'label' => 'form.worship.leader',
                'required' => false,
            ])
            ->add('estimatedMembers', NumberType::class, [
                'label' => 'form.worship.estimatedMembers',
                'html5' => true,
            ])
            ->add('speakerPhoto', TextType::class, [
                'label' => 'form.worship.speakerPhoto',
                'required' => false,
            ])
            ->add('leaderPhoto', TextType::class, [
                'label' => 'form.worship.leaderPhoto',
                'required' => false,
            ])
        ;
    }
}
