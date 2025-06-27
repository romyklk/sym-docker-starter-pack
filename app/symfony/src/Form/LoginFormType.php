<?php

namespace App\Form;

use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class LoginFormType extends AbstractType
{
    public function getBlockPrefix(): ?string
    {
        return '';
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.login.validation.email.required',
                    ]),
                    new Email([
                        'message' => 'app.login.validation.email.invalid',
                    ]),
                ],
            ])
            ->add('password', PasswordType::class, [
                'mapped' => false,
                'attr' => [
                    'autocomplete' => 'new-password',
                    'class' => 'form-control',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.login.validation.password.required',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'app.login.validation.password.min_length',
                        // max length allowed by Symfony for security reasons
                        'max' => 4096,
                        'maxMessage' => 'app.login.validation.password.max_length',
                    ]),
                ],
            ])
            ->add('_remember_me', CheckboxType::class, [
                'label' => 'app.login.remember_me',
                'required' => false,
                'mapped' => false,
            ])
            ->add('captcha', Recaptcha3Type::class, [
                'mapped' => false,
                'constraints' => [
                    new Recaptcha3([
                        'message' => 'Veuillez valider le captcha',
                    ]),
                ],
                'action_name' => 'login',
            ])
        ;
    }
}
