<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Contribution;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContributionType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contribution::class,
            'translation_domain' => 'contribution',
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'contribution.show.name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'contribution.form.contribution_name',
                    'autocomplete' => 'off',
                ],
            ])
            ->add('targetBalance', MoneyType::class, [
                'label' => 'contribution.form.financial_goal',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '0.00',
                    'autocomplete' => 'off',
                ],
                'required' => false,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'contribution.form.description_label',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'contribution.form.description_placeholder',
                    'rows' => 3,
                    'autocomplete' => 'off',
                ],
            ])
            ->add('color', ColorType::class, [
                'label' => 'contribution.form.color',
                'required' => false,
                'attr' => [
                    'class' => 'form-control form-control-color',
                    'autocomplete' => 'off',
                ],
            ]);
    }
}
