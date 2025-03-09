<?php

namespace App\Form;

use App\Entity\LinkRegister;
use App\Entity\CategoryFonction;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;

class LinkRegisterType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => LinkRegister::class,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $now = new \DateTime();
        
        $builder
            ->add('expireDate', DateTimeType::class, [
                'label' => 'app.link-register.form.expire_date.label',
                'widget' => 'single_text',
                'html5' => true,
                'input_format' => 'Y-md\TH:i',
                'data' => $now,
                'attr' => [
                    'class' => 'form-control',
                    'min' => $now->format('Y-m-d\TH:i'),
                ],
                'constraints' => [
                    new GreaterThanOrEqual([
                        'value' => $now,
                        'message' => 'app.link-register.form.expire_date.invalid',
                    ]),
                ],
            ])
            ->add('categoryFonction', EntityType::class, [
                'class' => CategoryFonction::class,
                'choice_label' => 'name',
                'label' => 'app.link-register.form.category_fonction.label',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.link-register.form.category.required',
                    ]),
                ],
            ])
        ;
    }
}
