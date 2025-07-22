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
use Symfony\Contracts\Translation\TranslatorInterface;

class DonationType extends AbstractType
{
    public function __construct(
        private TokenStorageInterface $token,
        private TranslatorInterface $translator,
    ) {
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
            throw new \LogicException($this->translator->trans('app.donation.missing_user'));
        }

        $currentUser = $token->getUser();

        if (null === $currentUser->getEntite()) {
            throw new \LogicException($this->translator->trans('app.donation.missing_entity'));
        }

        $entite = $currentUser->getEntite();

        $builder
            ->add('name', TextType::class, [
                'label' => 'app.donation.form.name.title',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.donation.form.name.placeholder',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.donation.form.name.required',
                    ]),
                    new Length([
                        'min' => 2,
                        'max' => 100,
                        'minMessage' => 'app.donation.form.name.min_length',
                        'maxMessage' => 'app.donation.form.name.max_length',
                    ]),
                ],
            ])
            ->add('note', TextareaType::class, [
                'label' => 'app.donation.form.note.label',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.donation.form.note.placeholder',
                    'rows' => 3,
                ],
                'required' => false,
                'constraints' => [
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'app.donation.form.note.max',
                    ]),
                ],
            ])
            ->add('amount', MoneyType::class, [
                'label' => 'app.donation.form.amount.label',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'app.donation.form.amount.placeholder',
                ],
                'html5' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => 'app.donation.form.amount.required',
                    ]),
                    new Positive([
                        'message' => 'app.donation.form.amount.positive',
                    ]),
                ],
            ])
            ->add('dateDonation', DateType::class, [
                'label' => 'app.donation.form.dateDonation.label',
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
                'label' => 'app.donation.form.typeOperation.label',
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
                'label' => 'app.donation.form.typeDonation.label',
            ])
        ;

        if (null === $options['worship']) {
            $builder
                ->add('worship', EntityType::class, [
                    'class' => Worship::class,
                    'required' => false,
                    'choice_label' => 'name',
                    'placeholder' => 'Choisir un culte',
                    'data' => null,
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
