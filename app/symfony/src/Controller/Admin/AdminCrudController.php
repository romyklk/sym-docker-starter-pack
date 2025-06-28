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

/**
 * @extends AbstractCrudController<Admin>
 */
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
            ChoiceField::new('gender')
                ->setChoices(array_combine(
                    array_map(fn ($e) => $e->value, GenderEnum::cases()),
                    GenderEnum::cases()
                ))->onlyWhenCreating(),
            ChoiceField::new('role')
                ->setChoices(RoleEnum::cases())
                ->autocomplete()
                ->onlyWhenCreating(),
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
