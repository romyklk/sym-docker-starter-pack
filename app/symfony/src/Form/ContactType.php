<?php

namespace App\Form;

use App\Entity\Contact;
use Karser\Recaptcha3Bundle\Form\Recaptcha3Type;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class ContactType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class,
            'translation_domain' => 'contact',
            'choice_translation_domain' => 'contact',
            'validation_translation_domain' => 'contact',
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'contact_form',
            'attr' => [
                'class' => 'contact-form',
                'novalidate' => 'novalidate',
            ],
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'contact.form.fields.first_name.label',
                'translation_domain' => 'contact',
                'attr' => [
                    'placeholder' => 'contact.form.fields.first_name.placeholder',
                    'class' => 'form-control contact-input',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contact.form.fields.first_name.error.blank',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'contact.form.fields.first_name.error.min_length',
                        'maxMessage' => 'contact.form.fields.first_name.error.max_length',
                    ]),
                ],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'contact.form.fields.last_name.label',
                'translation_domain' => 'contact',
                'attr' => [
                    'placeholder' => 'contact.form.fields.last_name.placeholder',
                    'class' => 'form-control contact-input',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contact.form.fields.last_name.error.blank',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 150,
                        'minMessage' => 'contact.form.fields.last_name.error.min_length',
                        'maxMessage' => 'contact.form.fields.last_name.error.max_length',
                    ]),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'contact.form.fields.email.label',
                'translation_domain' => 'contact',
                'attr' => [
                    'placeholder' => 'contact.form.fields.email.placeholder',
                    'class' => 'form-control contact-input',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contact.form.fields.email.error.blank',
                    ]),
                    new Email([
                        'message' => 'contact.form.fields.email.error.invalid',
                    ]),
                ],
            ])
            ->add('number', TextType::class, [
                'label' => 'contact.form.fields.phone.label',
                'translation_domain' => 'contact',
                'required' => false,
                'attr' => [
                    'placeholder' => 'contact.form.fields.phone.placeholder',
                    'class' => 'form-control contact-input',
                ],
            ])
            ->add('serviceType', ChoiceType::class, [
                'label' => 'contact.form.fields.service_type.label',
                'translation_domain' => 'contact',
                'choices' => [
                    'contact.form.fields.service_type.choices.church_management' => 'church_management',
                    'contact.form.fields.service_type.choices.book_demo' => 'book_demo',
                    'contact.form.fields.service_type.choices.other' => 'other',
                ],
                'choice_translation_domain' => 'contact',
                'expanded' => true,
                'multiple' => false,
                'required' => true,
                'attr' => [
                    'class' => 'service-options',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contact.form.fields.service_type.error.blank',
                    ]),
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'contact.form.fields.message.label',
                'translation_domain' => 'contact',
                'attr' => [
                    'placeholder' => 'contact.form.fields.message.placeholder',
                    'rows' => 5,
                    'class' => 'form-control contact-textarea',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'contact.form.fields.message.error.blank',
                    ]),
                    new Length([
                        'min' => 10,
                        'minMessage' => 'contact.form.fields.message.error.min_length',
                    ]),
                ],
            ])
            ->add('privacyAccepted', CheckboxType::class, [
                'label' => 'contact.form.fields.privacy.label',
                'translation_domain' => 'contact',
                'label_html' => true,
                'required' => true,
                'attr' => [
                    'class' => 'form-check-input gdpr-checkbox',
                ],
                'label_attr' => [
                    'class' => 'form-check-label gdpr-label',
                ],
                'constraints' => [
                    new IsTrue([
                        'message' => 'contact.form.fields.privacy.error',
                    ]),
                ],
            ])
            ->add('captcha', Recaptcha3Type::class, [
                'action_name' => 'contact',
                'script_nonce_csp' => true,
                'mapped' => false,
            ])
        ;
    }
}
