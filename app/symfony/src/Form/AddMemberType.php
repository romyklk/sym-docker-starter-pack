<?php

namespace App\Form;

use App\Entity\Fonction;
use App\Entity\User;
use App\Enum\GenderEnum;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Vich\UploaderBundle\Form\Type\VichImageType;

class AddMemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'app.member.add.form.firstName',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.firstName',
                    'autocomplete' => 'given-name',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.member.add.form.validation.firstName.required',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'app.member.add.form.validation.firstName.min',
                        'maxMessage' => 'app.member.add.form.validation.firstName.max',
                    ]),
                ],
            ])

            ->add('lastName', TextType::class, [
                'label' => 'app.member.add.form.lastName',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.lastName',
                    'autocomplete' => 'family-name',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.member.add.form.validation.lastName.required']),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'app.member.add.form.validation.lastName.min',
                        'maxMessage' => 'app.member.add.form.validation.lastName.max',
                    ]),
                ],
            ]);

        if ($options['show_picture_field']) {
            $builder->add('pictureFile', VichImageType::class, [
                'label' => 'app.member.add.form.profile_picture.label',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.member.add.form.profile_picture.delete',
                'download_uri' => false,
                'image_uri' => true,
                'asset_helper' => true,
                'attr' => [
                    'class' => 'dropzone',
                    'accept' => 'image/*',
                ],
                'row_attr' => [
                    'class' => 'row',
                ],
            ]);
        }

        $builder
            ->add('email', EmailType::class, [
                'label' => 'app.member.add.form.email',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.email',
                    'autocomplete' => 'email',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.member.add.form.validation.email.required']),
                    new Email(['message' => 'app.member.add.form.validation.email.format']),
                ],
            ])
            ->add('phone', TelType::class, [
                'label' => 'app.member.add.form.phone',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.phone',
                    'pattern' => '[0-9 ]{10,}',
                    'autocomplete' => 'tel',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.member.add.form.validation.phone.required']),
                    new Regex([
                        'pattern' => '/^\+?[0-9\s-]{10,}$/',
                        'message' => 'app.member.add.form.validation.phone.format',
                    ]),
                ],
            ])
            ->add('address', TextType::class, [
                'label' => 'app.member.add.form.address',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.address',
                    'autocomplete' => 'street-address',
                ],
                'constraints' => [new NotBlank(['message' => 'app.member.add.form.validation.address.required'])],
            ])
            ->add('code_postal', TextType::class, [
                'label' => 'app.member.add.form.postal_code',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.postal_code',
                    'autocomplete' => 'postal-code',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'app.member.add.form.validation.postal_code.required']),
                    new Regex([
                        'pattern' => '/^\d{5}$/',
                        'message' => 'app.member.add.form.validation.postal_code.format',
                    ]),
                ],
            ])
            ->add('city', TextType::class, [
                'label' => 'app.member.add.form.city',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.city',
                    'autocomplete' => 'address-level2',
                ],
                'constraints' => [new NotBlank(['message' => 'app.member.add.form.validation.city.required'])],
            ])

            ->add('gender', ChoiceType::class, [
                'label' => 'app.member.add.form.gender',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.member.add.form.placeholder.gender',
                ],
                'constraints' => [new NotBlank(['message' => 'app.member.add.form.validation.gender.required'])],
                'choices' => GenderEnum::cases(),
                'choice_label' => fn (GenderEnum $gender) => 'form.gender.'.strtolower($gender->name),
                'choice_value' => fn (?GenderEnum $gender) => $gender?->value,
                'expanded' => false,
                'multiple' => false,
            ])

            ->add('fonction', EntityType::class, [
                'class' => Fonction::class,
                'choice_label' => 'name',
                'label' => 'app.member.add.form.function',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('birthdate', DateType::class, [
                'label' => 'app.member.add.form.birthdate',
                'required' => false,
                'widget' => 'single_text',
                'input' => 'datetime',
                'html5' => true,
                'format' => 'yyyy-MM-dd',
                'attr' => [
                    'class' => 'form-control',
                    'max' => (new \DateTime())->format('Y-m-d'),
                ],
            ])

        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'show_picture_field' => true,
        ]);

        $resolver->setAllowedTypes('show_picture_field', 'bool');
    }
}
