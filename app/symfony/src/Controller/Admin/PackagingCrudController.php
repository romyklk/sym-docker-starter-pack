<?php

namespace App\Controller\Admin;

use App\Entity\Packaging;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Packaging>
 */
class PackagingCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Packaging::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            TextField::new('name', 'Nom du pack'),
            IntegerField::new('nbEntite', 'Nombre d\'entités'),
            IntegerField::new('nbUser', 'Nombre d\'utilisateurs'),
            IntegerField::new('countManager', 'Nombre de managers'),
            NumberField::new('price', 'Prix (€)'),
            TextField::new('state', 'Statut')->hideOnIndex(),
            IntegerField::new('delailByMounth', 'Durée (mois)'),
            TextField::new('stripePrice', 'ID Stripe Price')->hideOnIndex(),
            TextareaField::new('description', 'Description'),
            TextField::new('option1', 'Option 1'),
            TextField::new('option2', 'Option 2'),
            TextField::new('option3', 'Option 3'),
            TextField::new('option4', 'Option 4'),
            TextField::new('option5', 'Option 5'),
            TextField::new('option6', 'Option 6'),
            TextField::new('option7', 'Option 7'),
            TextField::new('option8', 'Option 8'),
            TextField::new('option9', 'Option 9'),
            TextField::new('option10', 'Option 10'),
        ];
    }
}
