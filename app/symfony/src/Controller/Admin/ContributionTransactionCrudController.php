<?php

namespace App\Controller\Admin;

use App\Entity\ContributionTransaction;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<ContributionTransaction>
 */
class ContributionTransactionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ContributionTransaction::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            TextField::new('name'),
            TextEditorField::new('note'),
            NumberField::new('amount'),
            AssociationField::new('contribution'),
            AssociationField::new('createdBy'),
        ];
    }
}
