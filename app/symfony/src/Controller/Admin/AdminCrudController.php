<?php

namespace App\Controller\Admin;

use App\Entity\Admin;
use App\Enum\GenderEnum;
use App\Enum\RoleEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class AdminCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Admin::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            TextField::new('gender'),
            ChoiceField::new('gender')
                ->setChoices([
                    'Homme' => GenderEnum::MAN->value,
                    'Femme' => GenderEnum::WOMAN->value,
                ]),
            ChoiceField::new('role')
                ->setChoices([
                    'User' => RoleEnum::ROLE_USER->value,
                    'Admin' => RoleEnum::ROLE_ADMIN->value,
                    'Super Admin' => RoleEnum::ROLE_SUPER_ADMIN->value,
                ])->onlyWhenCreating(),
            TextField::new('lastName'),
            TextField::new('firstName'),
            TextField::new('email'),
            BooleanField::new('enabled'),
            TextField::new('username')->onlyWhenCreating(),
            TextField::new('password')->onlyWhenCreating(),
            DateTimeField::new('updatedAt')->onlyOnIndex(),
            DateTimeField::new('createdAt')->onlyOnIndex(),
        ];
    }
}
