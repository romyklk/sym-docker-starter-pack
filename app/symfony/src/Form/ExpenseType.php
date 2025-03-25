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
                        'message' => 'app.expense.form.amount.required',
                    ]),
                    new GreaterThan([
                        'value' => 0,
                        'message' => 'app.expense.form.amount.positive',
                    ]),
                    new LessThanOrEqual([
                        'value' => $maxAmount,
                        'message' => 'app.expense.form.amount.balance',
                    ]),
                ],
            ])
            ->add('note', TextType::class, [
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.expense.form.note.required',
                    ]),
                    new Length([
                        'max' => 20,
                        'maxMessage' => 'app.expense.form.note.max',
                    ]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.expense.form.description.max',
                    ]),
                ],
            ])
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
                        'mimeTypesMessage' => 'app.expense.form.document.invalid',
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
