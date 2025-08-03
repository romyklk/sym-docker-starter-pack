<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\ContributionTransaction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContributionTransactionType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContributionTransaction::class,
            'translation_domain' => 'contribution',
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'contribution.creat.form_transaction.transaction_name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'contribution.creat.form_transaction.name_placeholder',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contribution.creat.form_transaction.contributor_name_not_blank',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'contribution.creat.form_transaction.contributor_name_min_length',
                        'maxMessage' => 'contribution.creat.form_transaction.contributor_name_max_length',
                    ]),
                ],
            ])
            ->add('amount', MoneyType::class, [
                'label' => 'contribution.creat.form_transaction.amount',
                'currency' => 'EUR',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => '100.00',
                    'autocomplete' => 'off',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contribution.creat.form_transaction.amount_not_blank',
                    ]),
                    new GreaterThanOrEqual([
                        'value' => 0,
                        'message' => 'contribution.creat.form_transaction.amount_min_value',
                    ]),
                ],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'contribution.creat.form_transaction.note',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'contribution.creat.form_transaction.note_placeholder',
                    'rows' => 3,
                    'autocomplete' => 'off',
                ],
            ]);
    }
}
