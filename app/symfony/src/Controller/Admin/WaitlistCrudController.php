<?php

namespace App\Controller\Admin;

use App\Entity\Waitlist;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;

class WaitlistCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Waitlist::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            EmailField::new('email'),
            DateTimeField::new('createdAt', 'Créé le')->onlyOnIndex(),
        ];
    }
}
