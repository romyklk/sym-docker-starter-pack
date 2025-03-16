<?php

namespace App\Form;

use App\Entity\Invite;
use App\Enum\GenderEnum;
use App\Enum\RoleInviteEnum;
use App\Enum\TypeInviteEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class InviteType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Invite::class,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gender', ChoiceType::class, [
                'label' => 'app.register.form.gender',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'sex',
                ],
                'choices' => GenderEnum::cases(),
                'choice_label' => fn (GenderEnum $gender) => 'form.gender.'.strtolower($gender->name),
                'choice_value' => fn (?GenderEnum $gender) => $gender?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.gender.required',
                    ]),
                ],
            ])
            ->add('lastName', TextType::class, [
                'required' => true,
            ])
            ->add('firstName', TextType::class, [
                'required' => true,
            ])
            ->add('email', TextType::class, [
                'required' => true,
            ])
            ->add('phone', TextType::class, [
                'required' => true,
            ])
            ->add('role', ChoiceType::class, [
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => RoleInviteEnum::cases(),
                'choice_label' => fn (RoleInviteEnum $role) => 'form.invite.role.'.strtolower($role->name),
                'choice_value' => fn (?RoleInviteEnum $role) => $role?->value,
            ])
            ->add('type', ChoiceType::class, [
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => TypeInviteEnum::cases(),
                'choice_label' => fn (TypeInviteEnum $type) => 'form.invite.type.'.strtolower($type->name),
                'choice_value' => fn (?TypeInviteEnum $type) => $type?->value,
            ])
        ;
    }
}
