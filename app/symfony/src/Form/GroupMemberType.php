<?php

namespace App\Form;

use App\Entity\GroupMember;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Form\Type\VichImageType;

class GroupMemberType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'constraints' => [
                    new Assert\NotBlank(
                        [
                            'message' => 'app.group_member.form.name.not_blank',
                        ]
                    ),
                    new Assert\Length([
                        'min' => 3,
                        'max' => 80,
                        'minMessage' => 'app.group_member.form.name.min_length',
                        'maxMessage' => 'app.group_member.form.name.max_length',
                    ]),
                ],
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                ],
            ]);

        if (!$options['is_edit']) {
            $builder->add('pictureFile', VichImageType::class, [
                'label' => 'app.group-member.profile_picture.label',
                'required' => false,
                'allow_delete' => true,
                'delete_label' => 'app.group-member.profile_picture.delete',
                'download_uri' => false,
                'image_uri' => true,
                'asset_helper' => true,
                'attr' => [
                    'class' => 'form-control-file',
                    'accept' => 'image/*',
                ],
            ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GroupMember::class,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'group_member_form',
            'is_edit' => false,
        ]);
    }
}
