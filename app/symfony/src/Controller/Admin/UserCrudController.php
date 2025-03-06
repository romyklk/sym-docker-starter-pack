<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Enum\GenderEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            ChoiceField::new('gender')
                ->setChoices([
                    'Homme' => GenderEnum::MAN->value,
                    'Femme' => GenderEnum::WOMAN->value,
                ])->onlyWhenCreating(),
            TextField::new('lastName'),
            TextField::new('firstName'),
            TextField::new('email'),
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
