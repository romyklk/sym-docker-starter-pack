<?php

namespace App\Form;

use App\Entity\Worship;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Callback;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\Context\ExecutionContextInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Vich\UploaderBundle\Form\Type\VichFileType;

class WorshipType extends AbstractType
{
    public function __construct(
        private TranslatorInterface $translator,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => $this->translator->trans('app.worship.form.name.label', [], 'messages'),
                'attr' => ['placeholder' => 'app.worship.form.name.placeholder'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.worship.validation.name.not_blank',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'app.worship.validation.name.min_length',
                        'maxMessage' => 'app.worship.validation.name.max_length',
                    ]),
                ],
            ])
            ->add('subtitle', TextType::class, [
                'label' => 'app.worship.form.subtitle.label',
                'required' => false,
                'attr' => ['placeholder' => 'app.worship.form.subtitle.placeholder'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.worship.validation.subtitle.max_length',
                    ]),
                ],
            ])
            ->add('startDate', DateTimeType::class, [
                'label' => $this->translator->trans('app.worship.form.startDate.label', [], 'messages'),
                'widget' => 'single_text',
                'html5' => true,
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.worship.validation.startDate.not_blank',
                    ]),
                    new Callback([$this, 'validateStartDate']),
                ],
            ])
            ->add('endDate', DateTimeType::class, [
                'label' => $this->translator->trans('app.worship.form.endDate.label', [], 'messages'),
                'widget' => 'single_text',
                'html5' => true,
                'attr' => [
                    'min' => (new \DateTime())->format('Y-m-d\TH:i'),
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.worship.validation.endDate.not_blank',
                    ]),
                    new Callback([$this, 'validateEndDate']),
                ],
            ])
            ->add('theme', TextType::class, [
                'label' => 'app.worship.form.theme.label',
                'required' => false,
                'attr' => ['placeholder' => 'app.worship.form.theme.placeholder'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.worship.validation.theme.max_length',
                    ]),
                ],
            ])
            ->add('subtheme', TextType::class, [
                'label' => 'app.worship.form.subtheme.label',
                'required' => false,
                'attr' => ['placeholder' => 'app.worship.form.subtheme.placeholder'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.worship.validation.subtheme.max_length',
                    ]),
                ],
            ])
            ->add('speaker', TextType::class, [
                'label' => 'app.worship.form.speaker.label',
                'required' => false,
                'attr' => ['placeholder' => 'app.worship.form.speaker.placeholder'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.worship.validation.speaker.max_length',
                    ]),
                ],
            ])
            ->add('speakerPhotoFile', VichFileType::class, [
                'label' => 'app.worship.form.speakerPhoto.label',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.worship.form.speakerPhoto.delete_label',
                'download_uri' => false,
                'attr' => [
                    'class' => 'form-control-file',
                    'accept' => 'image/*',
                ],
                'help' => 'app.worship.form.speakerPhoto.help',
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/jpg', 'image/png'],
                        'mimeTypesMessage' => 'app.worship.validation.speakerPhoto.invalid_image',
                        'maxSizeMessage' => 'app.worship.validation.speakerPhoto.max_size',
                    ]),
                ],
            ])
            ->add('leader', TextType::class, [
                'label' => 'app.worship.form.leader.label',
                'required' => false,
                'attr' => ['placeholder' => 'app.worship.form.leader.placeholder'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.worship.validation.leader.max_length',
                    ]),
                ],
            ])
            ->add('leaderPhotoFile', VichFileType::class, [
                'label' => 'app.worship.form.leaderPhoto.label',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.worship.form.leaderPhoto.delete_label',
                'download_uri' => false,
                'attr' => [
                    'class' => 'form-control-file',
                    'accept' => 'image/*',
                ],
                'help' => 'app.worship.form.leaderPhoto.help',
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/jpg', 'image/png'],
                        'mimeTypesMessage' => 'app.worship.validation.speakerPhoto.invalid_image',
                        'maxSizeMessage' => 'app.worship.validation.speakerPhoto.max_size',
                    ]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'app.worship.form.description.label',
                'required' => false,
                'attr' => ['rows' => 4, 'placeholder' => 'app.worship.form.description.placeholder'],
            ])
        ;

        if (!$options['creation_mode']) {
            $builder->add('estimatedMembers', IntegerType::class, [
                'label' => 'app.worship.form.estimatedMembers.label',
                'required' => true,
                'attr' => [
                    'min' => 1,
                    'placeholder' => 'app.worship.form.estimatedMembers.placeholder',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.worship.validation.estimatedMembers.not_blank',
                    ]),
                    new Type([
                        'type' => 'integer',
                        'message' => 'app.worship.validation.estimatedMembers.type_integer',
                    ]),
                    new GreaterThanOrEqual([
                        'value' => 1,
                        'message' => 'app.worship.validation.estimatedMembers.min_value',
                    ]),
                ],
            ]);
        }
    }

    public function validateStartDate(?\DateTimeInterface $value, ExecutionContextInterface $context): void
    {
        if (null === $value) {
            return;
        }

        $now = new \DateTime('now');
        $today = new \DateTime($now->format('Y-m-d'));

        if ($value < $today) {
            $context->buildViolation('app.worship.validation.startDate.past_date')
                ->addViolation();
        }
    }

    public function validateEndDate(?\DateTimeInterface $value, ExecutionContextInterface $context): void
    {
        if (null === $value) {
            return;
        }

        $startDate = $context->getRoot()->get('startDate')->getData();

        if (null === $startDate) {
            return;
        }

        if ($value <= $startDate) {
            $context->buildViolation('app.worship.validation.endDate.invalid_end_date')
                ->addViolation();
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Worship::class,
            'creation_mode' => false,
            'translation_domain' => 'messages',
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'worship_form',
        ]);
    }
}
