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
                'message' => 'app.availability.form.validation.people.required',
            ]),
        ];

        // Ajouter la contrainte de validation pour le nombre maximum de personnes
        // seulement si des places sont disponibles
        if (null !== $availablePlaces && $availablePlaces > 0) {
            $messageStart = 'app.availability.form.validation.place.max_limit_start';
            $messageEnd = 'app.availability.form.validation.place.max_limit_end';
            $messageNumber = '{{ compared_value }}';

            $constraints[] = new LessThanOrEqual([
                'value' => $availablePlaces,
                'message' => $messageStart.' '.$messageNumber.' '.$messageEnd,
            ]);
        }

        return $constraints;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Meeting::class,
            'available_places' => null, // Nombre de places disponibles pour l'événement
            'show_number_of_people' => true, // Contrôle la visibilité du champ numberOfPeople
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'reservation_meeting_form',
        ]);

        $resolver->setAllowedTypes('available_places', ['null', 'int']);
        $resolver->setAllowedTypes('show_number_of_people', 'bool');
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gender', ChoiceType::class, [
                'label' => 'app.availability.form.label.gender',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'sex',
                ],
                'choices' => GenderEnum::cases(),
                'choice_label' => fn (GenderEnum $gender) => 'label.gender.'.strtolower($gender->name),
                'choice_value' => fn (?GenderEnum $gender) => $gender?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.validation.gender.required',
                    ]),
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'app.availability.form.label.last_name',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.last_name',
                    'class' => 'form-control',
                    'autocomplete' => 'family-name',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.validation.last_name.required',
                    ]),
                ],
            ])
            ->add('firstName', TextType::class, [
                'label' => 'app.availability.form.label.first_name',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.first_name',
                    'class' => 'form-control',
                    'autocomplete' => 'given-name',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.validation.first_name.required',
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'app.availability.form.label.email',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.email',
                    'class' => 'form-control',
                    'autocomplete' => 'email',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.validation.email.required',
                    ]),
                    new Email([
                        'message' => 'app.availability.form.validation.email.format',
                    ]),
                ],
            ])
            ->add('phone', TelType::class, [
                'label' => 'app.availability.form.label.phone',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.availability.form.placeholder.phone',
                    'pattern' => '[0-9 ]{10,}',
                    'autocomplete' => 'tel',
                ],
                'constraints' => [
                    new Regex([
                        'pattern' => '/^\+?[0-9\s-]{10,}$/',
                        'message' => 'app.availability.form.validation.phone.format',
                    ]),
                ],
            ])
            ->add('subject', TextType::class, [
                'label' => 'app.availability.form.label.subject',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.subject',
                    'class' => 'form-control',
                    'autocomplete' => 'subject',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.validation.subject.required',
                    ]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.availability.form.label.description',
                'attr' => [
                    'placeholder' => 'app.availability.form.placeholder.description',
                    'class' => 'form-control',
                    'autocomplete' => 'description',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.availability.form.alidation.description.required',
                    ]),
                ],
            ]);

        // Afficher le champ numberOfPeople seulement si l'option show_number_of_people est vraie
        if ($options['show_number_of_people']) {
            $builder->add('numberOfPeople', NumberType::class, [
                'label' => 'app.availability.form.label.people',
                'attr' => [
                    'placeholder' => 'app.availability.placeholder.people',
                    'class' => 'form-control',
                    'autocomplete' => 'number-of-people',
                    'min' => 1,
                    'max' => $options['available_places'] ?: null,
                ],
                'constraints' => $this->getNumberOfPeopleConstraints($options['available_places']),
            ]);
        }

        $builder->add('mode', ChoiceType::class, [
            'label' => 'app.availability.form.label.mode',
            'attr' => [
                'class' => 'form-control',
                'autocomplete' => 'mode',
            ],
            'choices' => MeetingModeEnum::cases(),
            'choice_label' => fn (MeetingModeEnum $mode) => 'label.mode.'.strtolower($mode->name),
            'choice_value' => fn (?MeetingModeEnum $mode) => $mode?->value,
            'translation_domain' => 'messages',
            'expanded' => false,
            'multiple' => false,
        ])
            ->add('type', ChoiceType::class, [
                'label' => 'app.availability.form.label.type',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'type',
                ],
                'choices' => MeetingTypeEnum::cases(),
                'choice_label' => fn (MeetingTypeEnum $type) => 'label.type.'.strtolower($type->name),
                'choice_value' => fn (?MeetingTypeEnum $type) => $type?->value,
                'translation_domain' => 'messages',
                'expanded' => false,
                'multiple' => false,
            ])
        ;
    }
}
