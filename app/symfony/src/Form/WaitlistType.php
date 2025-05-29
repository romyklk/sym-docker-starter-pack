<?php

namespace App\Form;

use App\Entity\Waitlist;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;

class WaitlistType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'home.waitlist.form.email.label',
                'attr' => [
                    'placeholder' => 'home.waitlist.form.email_placeholder',
                    'class' => 'waitlist-input',
                ],
                'constraints' => [
                    new NotBlank(['message' => 'home.waitlist.form.validation.email.not_blank']),
                    new Email(['message' => 'home.waitlist.form.validation.email.invalid']),
                ],
                'translation_domain' => 'home',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Waitlist::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'waitlist_form',
            // Désactiver explicitement reCAPTCHA pour ce formulaire
            'recaptcha3_enabled' => false,
            'attr' => [
                'class' => 'waitlist-form',
                'id' => 'waitlistForm',
                'novalidate' => 'novalidate',
            ],
        ]);
    }
}
