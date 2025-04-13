<?php

namespace App\Form;

use App\Entity\CategoryFonction;
use App\Entity\Fonction;
use App\Entity\User;
use App\Enum\GenderEnum;
use App\Manager\UserRegisterManager;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Vich\UploaderBundle\Form\Type\VichImageType;

class UserRegisterType extends AbstractType
{
    private ?CategoryFonction $categoryFonction = null;

    public function __construct(
        private readonly UserRegisterManager $userRegisterManager,
    ) {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);

        $resolver->setDefined(['category_fonction']);
        $resolver->setAllowedTypes('category_fonction', ['null', CategoryFonction::class]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $this->categoryFonction = $options['category_fonction'] ?? null;

        $builder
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
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
                'invalid_message' => 'app.register.validation.password.match',
                'error_bubbling' => false,
                'translation_domain' => 'validators',
                'required' => true,
                'first_options' => [
                    'label' => 'app.register.password.label',
                    'attr' => [
                        'class' => 'register__form-control register__form-control--icon',
                        'placeholder' => 'app.register.placeholder.password',
                        'autocomplete' => 'new-password',
                    ],
                    'constraints' => [
                        new NotBlank([
                            'message' => 'app.register.validation.password.required',
                        ]),
                    ],
                ],
                'second_options' => [
                    'label' => 'app.register.password.confirmation_label',
                    'attr' => [
                        'class' => 'register__form-control register__form-control--icon',
                        'placeholder' => 'app.register.placeholder.password_confirmation',
                        'autocomplete' => 'new-password',
                    ],
                    'constraints' => [
                        new NotBlank([
                            'message' => 'app.register.validation.password.required',
                        ]),
                    ],
                ],
            ])
            ->add('fonction', EntityType::class, [
                'class' => Fonction::class,
                'choice_label' => 'name',
                'label' => 'app.register.form.function',
                'attr' => [
                    'class' => 'form-control',
                    'autocomplete' => 'organization-title',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.register.validation.function.required',
                    ]),
                ],
                'choices' => $this->userRegisterManager->getFunctionsByCategory($this->categoryFonction),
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
            ->add('pictureFile', VichImageType::class, [
                'label' => 'app.register.form.profile_picture.label',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.register.form.profile_picture.delete',
                'download_uri' => false,
                'image_uri' => true,
                'asset_helper' => true,
                'attr' => [
                    'class' => 'dropzone',
                    'accept' => 'image/*',
                ],
            ])
            ->add('termsAccepted', CheckboxType::class, [
                'mapped' => false,
                'label' => 'app.terms.accept',
                'translation_domain' => 'messages',
                'required' => true,
                'attr' => [
                    'class' => 'form-check-input me-2',
                ],
                'label_attr' => [
                    'class' => 'form-check-label',
                ],
                'constraints' => [
                    new IsTrue([
                        'message' => 'app.terms.error',
                    ]),
                ],
            ])

        ;
    }
}
