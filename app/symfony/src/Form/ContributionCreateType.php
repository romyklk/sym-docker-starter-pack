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
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContributionCreateType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contribution::class,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la contribution',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Entrez le nom de la contribution',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le nom de la contribution ne peut pas être vide.',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'Le nom de la contribution doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le nom de la contribution ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('targetBalance', MoneyType::class, [
                'label' => 'Objectif financier',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '0.00',
                    'autocomplete' => 'off',
                ],
                'required' => false,
                'help' => 'Montant que vous souhaitez atteindre (optionnel)',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Décrivez l\'objectif de cette contribution...',
                    'rows' => 4,
                    'autocomplete' => 'off',
                ],
                'help' => 'Une description pour expliquer l\'usage de cette contribution',
            ])
            ->add('color', ColorType::class, [
                'label' => 'Couleur',
                'required' => false,
                'attr' => [
                    'class' => 'form-control form-control-color',
                    'autocomplete' => 'off',
                ],
                'help' => 'optionnel',
            ]);
    }
}
