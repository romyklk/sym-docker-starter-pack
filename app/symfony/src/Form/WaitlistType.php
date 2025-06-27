<?php

namespace App\Form;

use App\Entity\Waitlist;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Karser\Recaptcha3Bundle\Validator\Constraints\Recaptcha3;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

class WaitlistType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $locale = $options['locale'] ?? 'fr';

        $builder
            ->add('email', EmailType::class, [
                'label' => 'home.waitlist.form.email.label',
                'autocomplete' => false,
                'attr' => [
                    'placeholder' => 'home.waitlist.form.email_placeholder',
                    'class' => 'waitlist-input',
                    'data-controller' => false,
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'home.waitlist.form.validation.email.not_blank',
                    ]),
                    new Email([
                        'message' => 'home.waitlist.form.validation.email.invalid',
                    ]),
                ],
                'translation_domain' => 'home',
            ])
            ->add('captcha', Recaptcha3Type::class, [
                'constraints' => new Recaptcha3(),
                'action_name' => 'waitlist_submit',
                'locale' => $locale,
                'mapped' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Waitlist::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'waitlist_form',
            'locale' => 'fr',
            'attr' => [
                'class' => 'waitlist-form',
                'id' => 'waitlistForm',
                'novalidate' => 'novalidate',
            ],
        ]);

        $resolver->setAllowedTypes('locale', 'string');
    }
}
