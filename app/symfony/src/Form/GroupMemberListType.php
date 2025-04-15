<?php

namespace App\Form;

use App\Entity\GroupMemberList;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GroupMemberListType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('member', EntityType::class, [
                'class' => User::class,
                'autocomplete' => true,
                'label' => 'app.group-member-list.table-header.member',
                'choice_label' => 'userIdentifier',
                'query_builder' => function (UserRepository $repository) use ($options) {
                    return $repository->findByEntiteNotInGroupQueryBuilder(
                        $options['entite'], 
                        $options['group_id'] ?? null
                    );
                },
                'attr' => [
                    'class' => 'form-control',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GroupMemberList::class,
            'entite' => null,
            'group_id' => null, 
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'group_member_add-user',
        ]);
    }
}
