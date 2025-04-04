<?php

namespace App\Form;

use App\Entity\Donation;
use App\Entity\TypeDonation;
use App\Entity\User;
use App\Entity\Worship;
use App\Enum\OperationTypeEnum;
use App\Repository\WorshipRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;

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
                    'placeholder' => 'Nom du donateur',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le nom du donateur est obligatoire',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'Le nom doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le nom ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'Note',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Description ou informations supplémentaires',
                    'rows' => 3,
                ],
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'La note ne peut pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('amount', MoneyType::class, [
                'label' => 'Montant du don',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Montant du don',
                ],
                'html5' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le montant est obligatoire',
                    ]),
                    new Positive([
                        'message' => 'Le montant doit être supérieur à zéro',
                    ]),
                ],
            ])
            ->add('dateDonation', DateType::class, [
                'label' => 'Date du don',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('typeOperation', ChoiceType::class, [
                'choices' => OperationTypeEnum::cases(),
                'choice_label' => fn (OperationTypeEnum $typeOperation) => 'operation.type.'.strtolower($typeOperation->name),
                'choice_value' => fn (?OperationTypeEnum $typeOperation) => $typeOperation?->value,
                'attr' => [
                    'class' => 'form-control',
                ],
            ])
            ->add('typeDonation', EntityType::class, [
                'class' => TypeDonation::class,
                'choice_label' => function (TypeDonation $typeDonation) {
                    return $typeDonation->getName();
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
                ]);
        }
    }
}
