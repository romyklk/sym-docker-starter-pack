<?php

namespace App\Controller\Admin;

use App\Entity\Contribution;
use App\Enum\ContributionStatusEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Contribution>
 */
class ContributionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Contribution::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            ChoiceField::new('status')
                ->setChoices(array_combine(
                    array_map(fn ($e) => $e->value, ContributionStatusEnum::cases()),
                    ContributionStatusEnum::cases()
                ))->onlyWhenCreating(),
            TextField::new('name'),
            NumberField::new('balance'),
            NumberField::new('targetBalance'),
            TextEditorField::new('description'),
            ColorField::new('color'),
            AssociationField::new('church'),
            AssociationField::new('createdBy'),
        ];
    }
}
