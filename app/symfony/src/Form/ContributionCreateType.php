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
              'translation_domain' => 'contribution',
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'contribution.creat.form.contribution_name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' =>  'contribution.creat.form.contribution_name_placeholder',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contribution.creat.form.contribution_name_not_blank',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'contribution.creat.form.contribution_name_min_length',
                        'maxMessage' => 'contribution.creat.form.contribution_name_max_length',
                    ]),
                ],
            ])
            ->add('targetBalance', MoneyType::class, [
                'label' => 'contribution.creat.form.financial_goal',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '0.00',
                    'autocomplete' => 'off',
                ],
                'required' => false,
                'help' => 'contribution.creat.form.financial_goal_help',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'contribution.creat.form.description_label',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'contribution.creat.form.description_placeholder',
                    'rows' => 4,
                    'autocomplete' => 'off',
                ],
                'help' => 'contribution.creat.form.description_help',
            ])
            ->add('color', ColorType::class, [
                'label' => 'contribution.creat.form.color',
                'required' => false,
                'attr' => [
                    'class' => 'form-control form-control-color',
                    'autocomplete' => 'off',
                ],
                'help' => 'contribution.creat.form.optional_color',
            ]);
    }
}
