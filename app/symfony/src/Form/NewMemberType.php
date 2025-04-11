<?php

namespace App\Form;

use App\Entity\NewMember;
use App\Enum\GenderEnum;
use App\Enum\InvitedByEnum;
use App\Enum\ReceptionFeedbackEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class NewMemberType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => NewMember::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'new_member_form',
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gender', ChoiceType::class, [
                'label' => 'app.register.form.gender',
                'attr' => [
                    'class' => 'form-control',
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
                'label' => 'app.register.lastName',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.new_members.validation.lastName.required',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'app.new_members.validation.lastName.min',
                        'maxMessage' => 'app.new_members.validation.lastName.max',
                    ]),
                ],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'app.register.firstName',
                'attr' => [
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.new_members.validation.firstName.required',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'app.new_members.validation.firstName.min',
                        'maxMessage' => 'app.new_members.validation.firstName.max',
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.register.email',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('address', TextType::class, [
                'label' => 'app.register.address',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('phone', TextType::class, [
                'required' => false,
                'label' => 'app.register.phone',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('receptionFeedback', ChoiceType::class, [
                'label' => 'app.register.receptionFeedback',
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => ReceptionFeedbackEnum::cases(),
                'choice_label' => fn (ReceptionFeedbackEnum $receptionFeedback) => 'form.receptionFeedback.'.strtolower($receptionFeedback->name),
                'choice_value' => fn (?ReceptionFeedbackEnum $receptionFeedback) => $receptionFeedback?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
                'required' => false,
            ])
            ->add('invitedBy', ChoiceType::class, [
                'label' => 'app.register.invitedBy',
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => InvitedByEnum::cases(),
                'choice_label' => fn (InvitedByEnum $invitedBy) => 'form.invitedBy.'.strtolower($invitedBy->name),
                'choice_value' => fn (?InvitedByEnum $invitedBy) => $invitedBy?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
                'required' => false,
            ])
            ->add('hasChurch', ChoiceType::class, [
                'label' => 'app.register.hasChurch',
                'attr' => [
                    'class' => 'form-control',
                ],
                'choices' => [
                    'form.hasChurch.yes' => true,
                    'form.hasChurch.no' => false,
                ],
                'choice_label' => fn (bool $hasChurch) => 'form.hasChurch.'.($hasChurch ? 'yes' : 'no'),
                'choice_value' => fn (?bool $hasChurch) => $hasChurch,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
                'required' => false,
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'label' => 'app.register.description',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
        ;
    }
}
