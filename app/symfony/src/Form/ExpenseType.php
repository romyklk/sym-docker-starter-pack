<?php

namespace App\Form;

use App\Entity\Expense;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Vich\UploaderBundle\Form\Type\VichFileType;

class ExpenseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('amount', MoneyType::class, [
                'label' => 'app.middle.expense.amount',
                'currency' => 'EUR',
                'scale' => 2,
                'html5' => false,
                'grouping' => false,
                'divisor' => 1,
                'attr' => [
                    'placeholder' => 'Ex: 150,50',
                    'inputmode' => 'decimal',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le montant est obligatoire',
                    ]),
                ],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'app.middle.expense.note',
                'required' => true,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Description de la transaction...',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'La description est obligatoire',
                    ]),
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'La description ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('documentFile', VichFileType::class, [
                'label' => 'app.middle.expense.document',
                'required' => false,
                'allow_delete' => true,
                'download_uri' => true,
                'download_label' => 'Télécharger',
                'delete_label' => 'Supprimer',
                'asset_helper' => true,
                'attr' => [
                    'class' => 'file-upload-input',
                ],
                'help' => 'Facultatif. PDF, JPG ou PNG (max 5Mo)',
                'constraints' => [
                    new File([
                        'maxSize' => '5M',
                        'mimeTypes' => [
                            'application/pdf',
                            'image/jpeg',
                            'image/png',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger un fichier PDF ou une image valide (JPEG, PNG)',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Expense::class,
        ]);
    }
}
