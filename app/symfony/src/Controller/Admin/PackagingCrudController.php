<?php

namespace App\Controller\Admin;

use App\Entity\Packaging;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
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
        ];
    }
}
