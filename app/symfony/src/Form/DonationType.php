<?php

namespace App\Form;

use App\Entity\Donation;
use App\Entity\TypeDonation;
use App\Entity\TypeOperation;
use App\Entity\User;
use App\Entity\Worship;
use App\Repository\WorshipRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class DonationType extends AbstractType
{
    public function __construct(private TokenStorageInterface $token)
    {
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donation::class,
            'worship' => null,
        ]);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $token = $this->token->getToken();

        if (null === $token || !$token->getUser() instanceof User) {
            throw new \LogicException('The DonationType requires a current user!');
        }

        $currentUser = $token->getUser();

        if (null === $currentUser->getEntite()) {
            throw new \LogicException('The DonationType requires a current user with an entity!');
        }

        $entite = $currentUser->getEntite();

        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('note', TextType::class, [
                'label' => 'Note',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('amount', NumberType::class, [
                'label' => 'Montant',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('dateDonation', null, [
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('typeOperation', EntityType::class, [
                'class' => TypeOperation::class,
                'choice_label' => function (TypeOperation $typeOperation) {
                    return sprintf('%s', 'type_operation.'.$typeOperation->getName());
                },
                'choice_value' => 'name',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('typeDonation', EntityType::class, [
                'class' => TypeDonation::class,
                'choice_label' => function (TypeDonation $typeDonation) {
                    return sprintf('%s', 'type_donation.'.$typeDonation->getName());
                },
                'choice_value' => 'name',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
        ;

        if (null === $options['worship']) {
            $builder
                ->add('worship', EntityType::class, [
                    'class' => Worship::class,
                    'choice_label' => 'name',
                    'attr' => [
                        'class' => 'form-control',
                    ],
                    'query_builder' => function (WorshipRepository $worshipRepository) use ($entite) {
                        return $worshipRepository->createQueryBuilder('w')
                            ->andWhere('w.entity = :entite')
                            ->orderBy('w.entity', 'ASC')
                            ->setParameter('entite', $entite)
                        ;
                    },
                ])
            ;
        }
    }
}
