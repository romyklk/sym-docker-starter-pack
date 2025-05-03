<?php

namespace App\Form;

use App\Entity\Meeting;
use App\Enum\GenderEnum;
use App\Enum\MeetingModeEnum;
use App\Enum\MeetingTypeEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class MeetingType extends AbstractType
{
    /**
     * Génère les contraintes de validation pour le champ numberOfPeople
     * en fonction du nombre de places disponibles.
     *
     * @return array<int, \Symfony\Component\Validator\Constraint>
     */
    private function getNumberOfPeopleConstraints(?int $availablePlaces): array
    {
        $constraints = [
            new NotBlank([
                'message' => 'app.register.validation.numberOfPeople.required',
            ]),
        ];

        // Ajouter la contrainte de validation pour le nombre maximum de personnes
        // seulement si des places sont disponibles
        if (null !== $availablePlaces && $availablePlaces > 0) {
            $constraints[] = new LessThanOrEqual([
                'value' => $availablePlaces,
                'message' => 'Vous ne pouvez pas réserver plus de {{ compared_value }} place(s) disponible(s).',
            ]);
        }

        return $constraints;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Meeting::class,
            'available_places' => null, // Nombre de places disponibles pour l'événement
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'reservation_meeting_form',
        ]);

        $resolver->setAllowedTypes('available_places', ['null', 'int']);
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
                'label' => 'app.register.form.lastName',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.lastname',
                    'class' => 'form-control',
                    'autocomplete' => 'family-name',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.lastName.required',
                    ]),
                ],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'app.register.form.firstName',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.firstname',
                    'class' => 'form-control',
                    'autocomplete' => 'given-name',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.firstName.required',
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.register.form.email',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.email',
                    'class' => 'form-control',
                    'autocomplete' => 'email',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.email.required',
                    ]),
                    new Email([
                        'message' => 'app.register.validation.email.format',
                    ]),
                ],
            ])
            ->add('phone', TelType::class, [
                'label' => 'app.register.form.phone',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.register.placeholder.phone',
                    'pattern' => '[0-9 ]{10,}',
                    'autocomplete' => 'tel',
                ],
                'constraints' => [
                    new Regex([
                        'pattern' => '/^\+?[0-9\s-]{10,}$/',
                        'message' => 'app.register.validation.phone.format',
                    ]),
                ],
            ])
            ->add('subject', TextType::class, [
                'label' => 'app.register.form.subject',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.subject',
                    'class' => 'form-control',
                    'autocomplete' => 'subject',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.subject.required',
                    ]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.register.form.description',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.description',
                    'class' => 'form-control',
                    'autocomplete' => 'description',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.description.required',
                    ]),
                ],
            ])
            ->add('numberOfPeople', NumberType::class, [
                'label' => 'app.register.form.numberOfPeople',
                'attr' => [
                    'placeholder' => 'app.register.placeholder.numberOfPeople',
                    'class' => 'form-control',
                    'autocomplete' => 'number-of-people',
                    'min' => 1,
                    'max' => $options['available_places'] ?: null,
                ],
                'constraints' => $this->getNumberOfPeopleConstraints($options['available_places']),
            ])
            ->add('mode', ChoiceType::class, [
                'label' => 'app.register.form.mode',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'mode',
                ],
                'choices' => MeetingModeEnum::cases(),
                'choice_label' => fn (MeetingModeEnum $mode) => 'form.mode.'.strtolower($mode->name),
                'choice_value' => fn (?MeetingModeEnum $mode) => $mode?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'app.register.form.type',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'type',
                ],
                'choices' => MeetingTypeEnum::cases(),
                'choice_label' => fn (MeetingTypeEnum $type) => 'form.type.'.strtolower($type->name),
                'choice_value' => fn (?MeetingTypeEnum $type) => $type?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
            ])
        ;
    }
}
