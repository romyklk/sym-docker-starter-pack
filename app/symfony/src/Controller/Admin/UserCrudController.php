<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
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

/**
 * @extends AbstractCrudController<User>
 */
class UserCrudController extends AbstractCrudController
{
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
            TextField::new('username')->onlyWhenCreating(),
            TextField::new('password')->onlyWhenCreating(),
            AssociationField::new('entite'),
            AssociationField::new('fonction'),
            DateTimeField::new('updatedAt')->onlyOnIndex(),
            DateTimeField::new('createdAt')->onlyOnIndex(),
        ];
    }
}
