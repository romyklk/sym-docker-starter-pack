<?php

namespace App\Controller\Admin;

use App\Entity\Fonction;
use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * @extends AbstractCrudController<User>
 */
class UserCrudController extends AbstractCrudController
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $emailOperator = Action::new('emailOperator', 'E-mail personnalisé', 'fa fa-envelope')
            ->linkToRoute('app_email_operator', function (User $user) {
                return [
                    'entity' => $user->getId(),
                    'entityClass' => 'user',
                ];
            })
        ;

        return $actions
            ->add(Crud::PAGE_INDEX, $emailOperator)
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            ChoiceField::new('gender')
                ->setChoices(array_combine(
                    array_map(fn ($e) => $e->value, GenderEnum::cases()),
                    GenderEnum::cases()
                ))->onlyWhenCreating(),
            TextField::new('lastName'),
            TextField::new('firstName'),
            TextField::new('email'),
            ChoiceField::new('role')
                ->setLabel('Rôle')
                ->setChoices(array_combine(
                    array_map(fn ($e) => $e->value, RoleEnum::cases()),
                    RoleEnum::cases()
                ))
                ->renderExpanded(false)
                ->renderAsBadges(),
            BooleanField::new('enabled'),
            TextField::new('plainPassword', 'Mot de passe')
                ->onlyOnForms()
                ->setRequired(false),
            AssociationField::new('entite'),
            AssociationField::new('fonction')
                ->formatValue(function ($value, $entity) {
                    if ($value instanceof Fonction) {
                        return sprintf('%s - %s',
                            $value->getCategory()?->getName() ?? 'Sans catégorie',
                            $value->getName()
                        );
                    }

                    return '';
                })
                ->setFormTypeOption('choice_label', function (Fonction $fonction): string {
                    return sprintf('%s - %s',
                        $fonction->getCategory()?->getName() ?? 'Sans catégorie',
                        $fonction->getName()
                    );
                }),
            DateTimeField::new('updatedAt')->onlyOnIndex(),
            DateTimeField::new('createdAt')->onlyOnIndex(),
        ];
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->handlePasswordAndFields($entityInstance);

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $this->handlePasswordAndFields($entityInstance);

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function handlePasswordAndFields(User $user): void
    {
        // 1. hash password
        if ($user->getPlainPassword()) {
            $hashedPassword = $this->passwordHasher->hashPassword($user, $user->getPlainPassword());
            $user->setPassword($hashedPassword);
            $user->setPlainPassword(null);
        }

        // 2. set username to email
        $user->setUsername($user->getEmail());

        // 3. Defined if entite is null
        if (null !== $user->getEntite()) {
            $user->setOrganization($user->getEntite()->getOrganization());
        }
    }
}
