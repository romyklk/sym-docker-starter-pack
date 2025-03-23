<?php

namespace App\Form;

use App\Entity\Expense;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;

class ExpenseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (!isset($options['max_amount'])) {
            throw new \InvalidArgumentException('L\'option "max_amount" est obligatoire pour ExpenseWithdrawType');
        }

        $maxAmount = $options['max_amount'];

        $builder
            ->add('amount', MoneyType::class, [
                'attr' => [
                    'placeholder' => 'Ex: 150,50',
                    'min' => 0.01,
                    'step' => 0.01,
                    'max' => $maxAmount,
                    'class' => 'budget__transaction-section-amount',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Veuillez entrer un montant',
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'Le montant du retrait doit être positif',
                    ]),
                    new LessThanOrEqual([
                        'value' => $maxAmount,
                        'message' => 'Le montant du retrait ne peut pas dépasser le solde disponible',
                    ]),
                ],
            ])
            ->add('note', TextType::class, [
                'constraints' => [
                    new NotBlank([
                        'message' => 'Veuillez entrer une note pour ce retrait',
                    ]),
                    new Length([
                        'max' => 100,
                        'maxMessage' => 'La note ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
           /*  ->add('description', TextareaType::class, [
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'La description ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ]) */
            ->add('documentFile', FileType::class, [
                'required' => false,
                'mapped' => true,
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => [
                            'application/pdf',
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger un document PDF, JPG ou PNG valide',
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Expense::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'expense_withdraw_form',
        ]);

        $resolver->setRequired('max_amount');
    }
}
