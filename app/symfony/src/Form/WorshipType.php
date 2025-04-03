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
use Vich\UploaderBundle\Form\Type\VichFileType;

class WorshipType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du culte',
                'attr' => ['placeholder' => 'Ex: Culte dominical'],
                'constraints' => [
                    new NotBlank(['message' => 'Le nom du culte ne peut pas être vide.']),
                    new Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => 'Le nom du culte doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le nom du culte ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('subtitle', TextType::class, [
                'label' => 'Sous-titre',
                'required' => false,
                'attr' => ['placeholder' => 'Ex: Célébration spéciale'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le sous-titre ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('startDate', DateTimeType::class, [
                'label' => 'Date et heure de début',
                'widget' => 'single_text',
                'html5' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La date de début est requise.']),
                    new Callback([$this, 'validateStartDate']),
                ],
            ])
            ->add('endDate', DateTimeType::class, [
                'label' => 'Date et heure de fin',
                'widget' => 'single_text',
                'html5' => true,
                'constraints' => [
                    new NotBlank(['message' => 'La date de fin est requise.']),
                    new Callback([$this, 'validateEndDate']),
                ],
            ])
            ->add('theme', TextType::class, [
                'label' => 'Thème',
                'required' => false,
                'attr' => ['placeholder' => 'Ex: La foi et la persévérance'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le thème ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('subtheme', TextType::class, [
                'label' => 'Sous-thème',
                'required' => false,
                'attr' => ['placeholder' => 'Ex: Construire sur le roc'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le sous-thème ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('speaker', TextType::class, [
                'label' => 'Prédicateur',
                'required' => false,
                'attr' => ['placeholder' => 'Ex: Pasteur André Martin'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le nom du prédicateur ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('speakerPhotoFile', VichFileType::class, [
                'label' => 'Photo du prédicateur',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer la photo',
                'download_uri' => false,
                'attr' => [
                    'class' => 'form-control-file',
                    'accept' => 'image/*',
                ],
                'help' => 'Formats acceptés: JPG, PNG. Taille max: 2Mo',
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/jpg', 'image/png'],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, JPG ou PNG)',
                    ]),
                ],
            ])
            ->add('leader', TextType::class, [
                'label' => 'Modérateur',
                'required' => false,
                'attr' => ['placeholder' => 'Ex: Diacre Robert Leroy'],
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le nom du leader ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('leaderPhotoFile', VichFileType::class, [
                'label' => 'Photo du modérateur',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'Supprimer la photo',
                'download_uri' => false,
                'attr' => [
                    'class' => 'form-control-file',
                    'accept' => 'image/*',
                ],
                'help' => 'Formats acceptés: JPG, PNG. Taille max: 2Mo',
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/jpg', 'image/png'],
                        'mimeTypesMessage' => 'Veuillez télécharger une image valide (JPEG, JPG ou PNG)',
                    ]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['rows' => 4, 'placeholder' => 'Décrivez le contenu et les objectifs du culte...'],
            ])
        ;

        if (!$options['creation_mode']) {
            $builder->add('estimatedMembers', IntegerType::class, [
                'label' => 'Nombre estimé de participants',
                'required' => true,
                'attr' => [
                    'min' => 1,
                    'placeholder' => 'Ex: 100',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Veuillez saisir le nombre estimé de participants.',
                    ]),
                    new Type([
                        'type' => 'integer',
                        'message' => 'Veuillez saisir un nombre entier.',
                    ]),
                    new GreaterThanOrEqual([
                        'value' => 1,
                        'message' => 'Le nombre doit être au moins égal à 1.',
                    ]),
                ],
            ]);
        }
    }

    public function validateStartDate(?\DateTimeInterface $value, ExecutionContextInterface $context): void
    {
        if ($value === null) {
            return;
        }

        $now = new \DateTime('now');
        $today = new \DateTime($now->format('Y-m-d'));

        if ($value < $today) {
            $context->buildViolation('La date de début ne peut pas être antérieure à aujourd\'hui')
                ->addViolation();
        }
    }


    public function validateEndDate(?\DateTimeInterface $value, ExecutionContextInterface $context): void
    {
        if ($value === null) {
            return;
        }

        $startDate = $context->getRoot()->get('startDate')->getData();

        if ($startDate === null) {
            return;
        }

        if ($value <= $startDate) {
            $context->buildViolation('La date de fin doit être supérieure à la date de début')
                ->addViolation();
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Worship::class,
            'creation_mode' => false,
        ]);
    }
}
