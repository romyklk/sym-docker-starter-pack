<?php

namespace App\Controller\Admin;

use App\Entity\Subscription;
use App\Enum\StateSubscriptionEnum;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Subscription>
 */
class SubscriptionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Subscription::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->onlyOnIndex(),
            DateTimeField::new('startedAt', 'Début'),
            DateTimeField::new('endedAt', 'Fin'),
            ChoiceField::new('status', 'Statut')
                ->setChoices([
                    'Actif' => StateSubscriptionEnum::ACTIVE,
                    'Expiré' => StateSubscriptionEnum::EXPIRED,
                    'Annulé' => StateSubscriptionEnum::CANCELLED,
                    'En attente' => StateSubscriptionEnum::PENDING,
                ]),
            AssociationField::new('organization', 'Organisation')->autocomplete(),
            AssociationField::new('packaging', 'Pack')->autocomplete(),
            AssociationField::new('user', 'Utilisateur')->autocomplete(),
            TextField::new('stripeSubscription', 'ID Stripe')->hideOnIndex(),
            TextField::new('invoiceUrl', 'Facture URL')->hideOnIndex(),
            DateTimeField::new('createdAt', 'Créé le')->onlyOnIndex(),
            DateTimeField::new('updatedAt', 'Mis à jour le')->onlyOnIndex(),
        ];
    }
}
