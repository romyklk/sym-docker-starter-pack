<?php

namespace App\Form;

use App\Entity\Budget;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;

class BudgetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = $builder->getData() && null !== $builder->getData()->getId();

        if (!$isEdit) {
            $builder->add('amount', MoneyType::class, [
                'label' => 'app.budget.form.amount',
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.budget.form.error.amount',
                    ]),
                    new Positive([
                        'message' => 'app.budget.form.error.amount_positive',
                    ]),
                ],
            ]);
        }
        $builder
            ->add('name', TextType::class, [
                'label' => 'app.budget.form.name',
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.budget.form.error.name',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'app.budget.form.error.min_name_length',
                        'maxMessage' => 'app.budget.form.error.max_name_length',
                    ]),
                ],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'app.budget.form.description',
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.budget.form.error.description',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Budget::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'budget_form',
        ]);
    }
}
